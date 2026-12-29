<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Company\CompanyClientRepositoryInterface;
use App\Repositories\Employee\EmployeeRepositoryInterface;
use App\Models\State;
use App\Models\CompanyClient;
use App\Models\Employee;
use App\Models\Plan;
use App\Models\Service;
use App\Models\Party;
use App\Models\LeadCancelReason;
use App\Models\LeadPipeline;
use App\Models\LeadSource;
use App\Models\Quotation;
use App\Models\QuotationDetail;
use App\Models\DealDone;
use App\Models\LeadMaster;
use App\Models\DealCancel;
use App\Models\UdfMaster;
use App\Models\LeadUdfData;
use App\Models\LeadHistory;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon; // Make sure Carbon is used
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Helpers\WhatsAppHelper;
use App\Support\CompanyLeadSummary;


use Illuminate\Support\Facades\DB;

class CompanyClientController extends Controller
{
    protected $clientRepo;
    protected $employeeRepo;

    public function __construct(CompanyClientRepositoryInterface $clientRepo, EmployeeRepositoryInterface $employeeRepo)
    {
        $this->clientRepo = $clientRepo;
        $this->employeeRepo = $employeeRepo;
    }

    public function index(Request $request)
    {
        try {

            $search = $request->input('search');

            $query = $this->clientRepo->query();

            if ($search) {
                $query->where('company_name', 'like', '%' . $search . '%');
            }
            $clients = $query->with(['employee', 'state', 'plan'])->orderBy('company_id', 'desc')->paginate(config('app.per_page'))->withQueryString();

            $companyIds = $clients->getCollection()->pluck('company_id');

            $employees = Employee::where('isCompanyAdmin', 1)->get();
            $activeLeadCounts = LeadMaster::active()
                ->whereIn('iCustomerId', $clients->pluck('company_id'))
                ->selectRaw('iCustomerId, COUNT(*) as aggregate')
                ->groupBy('iCustomerId')
                ->pluck('aggregate', 'iCustomerId');
                
            
            // Assign total leads to each client
            $leadSummary = CompanyLeadSummary::forCompanies($companyIds);

            foreach ($clients as $client) {
                $client->active_leads = (int) $activeLeadCounts->get($client->company_id, 0);

                $summary = $leadSummary->get($client->company_id);
                $client->total_leads = (int) ($summary->total_leads ?? 0);
                $client->last_lead_date = $summary->last_lead_at ?? null;
                $client->last_lead_entry_at = $client->last_lead_date;
            }

            return view('admin.company_client.index', compact('clients', 'search'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    /** Employee list shown in the popup when a company name is clicked. */
    public function employees($id)
    {
        $company = CompanyClient::findOrFail($id);

        return view('admin.company_client.employees', ['company' => $company]
            + CompanyLeadSummary::forEmployees((int) $company->company_id));
    }

    public function create()
    {

        try {

            $states = State::pluck('stateName', 'stateId')->toArray(); // Adjust field names as per your DB
            $plans = Plan::where(['iStatus' => 1, 'isDelete' => 0])->pluck('plan_name', 'plan_id')->toArray();

            $planDetails = Plan::all()->keyBy('plan_id')->map(function ($plan) {
                return [
                    'amount' => $plan->plan_amount,
                    'days' => $plan->plan_days,
                ];
            });

            return view('admin.company_client.create', compact('states', 'planDetails', 'plans'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|unique:company_client_master,email',
            'password' => 'required|min:6',
            'no_of_users' => 'required',
            'subscription_start_date' => 'required|date',
            'subscription_end_date' => 'nullable|date|after_or_equal:subscription_start_date',
            'GST' => [
                'nullable', // or 'required' if mandatory
                'string',
                'max:100',
                'regex:/^(\d{2}[A-Z]{5}\d{4}[A-Z]{1}[A-Z\d]{1}[Z]{1}[A-Z\d]{1})$/'
            ],

        ], [
            'email.required' => 'Email is required.',
            'email.unique' => 'This email already exists.',
        ]);

        try {

            $data = $request->all();
            $data['no_of_users'] = $request->no_of_users;
            $data['isNotifyApi'] = $request->notify_api; // 0 or 1

            // Use the subscription dates entered in the form (not today's date)
            $data = array_merge($data, $this->resolveSubscriptionDates($request));

            // Hash the password if provided
            if (!empty($request->password)) {
                $data['password'] = Hash::make($request->password);
            }

            $client = CompanyClient::create($data);

            // Store also in employee_master as isCompanyAdmin = 1
            $guid = Str::uuid();
            Employee::create([
                'guid'     => $guid,
                'company_id'     => $client->company_id,
                'emp_name'       => $client->company_name ?? '',
                'emp_mobile'     => $client->mobile ?? '',
                'emp_email'      => $client->email ?? '',
                'emp_loginId'    => $client->email ?? '',
                'password'       => $client->password,
                'isCompanyAdmin' => 1,
                'can_access_LMS' => 1,
                'role_id'        => 2,
            ]);

            if (!empty($client->mobile)) 
            {
                // your whatsapp template name, example: "welcome_client"
                $templateName = "login_update"; // change to your actual template name

                // your template parameters
                $templateParams = [
                    $client->contact_person_name,
                    $client->company_name,  
                    $client->mobile,
                    $request->password
                ];

                WhatsAppHelper::sendTemplateMessage(
                    $client->mobile,
                    $templateName,
                    $templateParams
                );
            }
            $lead_pipelines = [
                [
                    'company_id' => $client->company_id,
                    'pipeline_name' => 'New Lead',
                    'slugname' => Str::slug('New Lead'),
                    'admin' => 1,
                    'followup_needed' => 'no',
                    'color' => '#FF5733',
                    'icon' => '<i class="fa-solid fa-plus"></i>',
                    'created_at' => now()
                ],
                [
                    'company_id' => $client->company_id,
                    'pipeline_name' => 'Deal Done',
                    'slugname' => Str::slug('Deal Done'),
                    'admin' => 1,
                    'followup_needed' => 'no',
                    'color' => '#33C1FF',
                    'icon' => '<i class="fa-solid fa-check"></i>',
                    'created_at' => now()
                ],
                [
                    'company_id' => $client->company_id,
                    'pipeline_name' => 'Deal Pending',
                    'slugname' => Str::slug('Deal Pending'),
                    'admin' => 1,
                    'followup_needed' => 'no',
                    'color' => '#28A745',
                    'icon' => '<i class="fa-solid fa-hourglass-start"></i>',
                    'created_at' => now()
                ],
                [
                    'company_id' => $client->company_id,
                    'pipeline_name' => 'Deal Cancel',
                    'slugname' => Str::slug('Deal Cancel'),
                    'admin' => 1,
                    'followup_needed' => 'no',
                    'color' => '#FFC107',
                    'icon' => '<i class="fa-solid fa-xmark"></i>',
                    'created_at' => now()
                ]
            ];

            foreach ($lead_pipelines as $lead_pipeline) {
                LeadPipeline::create($lead_pipeline);
            }

            $lead_cancel_reasons = [
                [
                    'company_id' => $client->company_id,
                    'reason' => 'No longer interested'
                ],
                [
                    'company_id' => $client->company_id,
                    'reason' => 'Budget constraints'
                ],
                [
                    'company_id' => $client->company_id,
                    'reason' => 'Project postponed or canceled'
                ]
            ];

            foreach ($lead_cancel_reasons as $lead_cancel_reason) {
                LeadCancelReason::create($lead_cancel_reason);
            }


            return redirect()->route('company-client.index')->with('success', 'Client created successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {

            $client = $this->clientRepo->find($id);
            $states = State::pluck('stateName', 'stateId')->toArray();
            $plans = Plan::pluck('plan_name', 'plan_id')->toArray();

            $planDetails = Plan::all()->keyBy('plan_id')->map(function ($plan) {
                return [
                    'amount' => $plan->plan_amount,
                    'days' => $plan->plan_days,
                ];
            });

            return view('admin.company_client.edit', compact('client', 'states', 'plans', 'planDetails'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }


    public function update(Request $request, $id)
    {
        try {
            // Normalize email once
            if ($request->filled('email')) {
                $request->merge(['email' => strtolower(trim($request->email))]);
            }

            // Validate client email uniqueness (ignore this client)
            $request->validate([
                'email' => [
                    'required',
                    'email:rfc,dns',
                    Rule::unique('company_client_master', 'email')
                        ->ignore($id, 'company_id')
                        ->where(fn($q) => $q->where('isDeleted', 0)),
                ],
                'GST' => [
                    'nullable',
                    'string',
                    'max:100',
                    'regex:/^(\d{2}[A-Z]{5}\d{4}[A-Z]{1}[A-Z\d]{1}[Z]{1}[A-Z\d]{1})$/'
                ],
                'subscription_start_date' => 'required|date',
                'subscription_end_date' => 'nullable|date|after_or_equal:subscription_start_date',
            ]);

            // Find the client and the client's employee (if any)
            $client = $this->clientRepo->find($id);
            $currentEmployee = Employee::where('company_id', $client->company_id)->first();

            // Also ensure email is unique in employee_master, excluding the current employee
            if ($request->filled('email')) {
                $email = $request->email;
                $employeeQuery = Employee::where('emp_email', $email);
                if ($currentEmployee) {
                    $employeeQuery->where('emp_id', '!=', $currentEmployee->emp_id);
                }
                if ($employeeQuery->exists()) {
                    return back()->withErrors(['email' => 'This email is already used by another employee.'])->withInput();
                }
            }

            $data = $request->all();
            $data['no_of_users'] = $request->no_of_users;
            $data['isNotifyApi'] = $request->notify_api ?? 0; // 0 or 1

            // Use the subscription dates entered in the form (not today's date)
            $data = array_merge($data, $this->resolveSubscriptionDates($request));

            // If password provided, hash it for client (so Employee sync below can also use it)
            if (!empty($data['password'])) {
                $data['password'] = Hash::make($data['password']);
            }

            $this->clientRepo->update($id, $data);
            $client = $this->clientRepo->find($id);

            // Sync employee record with client (create if missing)
            $employee = $currentEmployee ?: new Employee(['company_id' => $client->company_id]);

            $employee->emp_name       = $client->company_name ?? '';
            $employee->emp_mobile     = $client->mobile ?? '';
            $employee->emp_email      = $client->email ?? '';
            $employee->isCompanyAdmin = 1;
            $employee->can_access_LMS = $client->can_access_LMS ?? 1;

            $employee->save();

            // $employee = Employee::where('emp_email', $client->email)->first();

            // if ($employee) {
            //     $employee->emp_name = $client->company_name;
            //     $employee->emp_mobile = $client->mobile;
            //     $employee->emp_email = $client->email;
            //     $employee->isCompanyAdmin = 1;
            //     $employee->can_access_LMS = $client->can_access_LMS ?? 1;

            //     if (!empty($data['password'])) {
            //         $employee->password = Hash::make($data['password']);
            //     }

            //     $employee->save();
            // }


            return redirect()->route('company-client.index')->with('success', 'Client updated successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
    /**
     * Build subscription start/end dates from the values entered in the form.
     * - Start date: the date the admin entered (falls back to today only if empty).
     * - End date: the date entered; if empty, start date + plan days.
     */
    private function resolveSubscriptionDates(Request $request): array
    {
        $startDate = $request->filled('subscription_start_date')
            ? Carbon::parse($request->subscription_start_date)->startOfDay()
            : Carbon::today();

        if ($request->filled('subscription_end_date')) {
            $endDate = Carbon::parse($request->subscription_end_date)->startOfDay();
        } else {
            $planDays = (int) ($request->plan_days ?? 0);
            $endDate = $startDate->copy()->addDays($planDays);
        }

        return [
            'subscription_start_date' => $startDate,
            'subscription_end_date'   => $endDate,
        ];
    }

    public function changepassword($id)
    {
        $userid = $id;

        return view('admin.company_client.changepassword', compact('userid'));
    }
    public function updatepassword(Request $request, $id)
    {

        $request->validate([
            'new_password' => 'required|min:6',
        ]);

        try {
            $hashedPassword = Hash::make($request->new_password);

            $employee = Employee::where('company_id', $id)->first();

            $this->employeeRepo->updatePassword($employee->emp_id, $hashedPassword);

            $this->clientRepo->updatePassword($id, $hashedPassword);

            //   return back()->with('success', 'Password updated successfully.');
            return redirect()->route('company-client.index')->with('success', 'Password updated successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'An error occurred while updating the password.');
        }
    }

    public function changeStatus($id)
    {
        $company = CompanyClient::findOrFail($id);
        $newStatus = $company->iStatus == 1 ? 0 : 1;
        // Update company
        $company->iStatus = $newStatus;
        $company->save();

        // Update employees to same status
        Employee::where('company_id', $id)->update([
            'iStatus' => $newStatus
        ]);


        return response()->json(['status' => true, 'new_status' => $company->iStatus]);
    }
    
    public function destroy(Request $request, $id = null)
    {
        try {
            $id = $request->company_id ?? '';
           

            $LeadPipeline = LeadPipeline::where('company_id', $id)->delete();
            $LeadCancelReason = LeadCancelReason::where('company_id', $id)->delete();
            $LeadSource = LeadSource::where('company_id', $id)->delete();
            $leadmaster = LeadMaster::where('iCustomerId', $id)->delete();
            $leadmaster = LeadHistory::where('iCustomerId', $id)->delete();

            $DealDone = DealDone::where('iCustomerId', $id)->delete();
            $DealCancel = DealCancel::where('iCustomerId', $id)->delete();
            
            $party = Party::where('iCompanyId', $id)->delete();
            $Service = Service::where('company_id', $id)->delete();
            
            $quotationIds = Quotation::where('iCompanyId', $id)->pluck('quotationId');

            // If no quotations found → skip deletion
            if ($quotationIds->isNotEmpty()) {

                // delete all quotation details in one query
                QuotationDetail::whereIn('quotationID', $quotationIds)->delete();
            }

            // delete quotations (even if none found, query is safe)
            Quotation::where('iCompanyId', $id)->delete();

            $udfIds = UdfMaster::where('company_id', $id)->pluck('id');
            if ($udfIds->isNotEmpty()) {

                    LeadUdfData::whereIn('udf_id', $udfIds)->delete();
                }
                    UdfMaster::where('company_id', $id)->delete();


            $employee = Employee::where('company_id', $id)->first();
            $this->employeeRepo->delete($employee->emp_id);
            $this->clientRepo->delete($id);


            return redirect()->route('company-client.index')->with('success', 'Client deleted successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
}