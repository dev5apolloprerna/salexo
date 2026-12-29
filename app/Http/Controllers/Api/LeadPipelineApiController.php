<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LeadMaster;
use App\Models\LeadPipeline;
use App\Support\SubscriptionAlert;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LeadPipelineApiController extends Controller
{
    public function lead_pipeline_list(Request $request)
    {
        try {
            $employee = Auth::guard('employee_api')->user();
            // dd($employee);
            if (!$employee) {
                return response()->json(['success' => false, 'message' => 'Unauthorized access'], 401);
            }

            // Optional: search/filter dashboard counts by a specific employee (e.g. admin picking a team member)
            $filterEmpId = $request->input('emp_id');

            $pipline = LeadPipeline::select(

                'lead_pipeline_master.pipeline_id',
                'lead_pipeline_master.pipeline_name',
                'lead_pipeline_master.slugname',
                'lead_pipeline_master.admin',
                'lead_pipeline_master.followup_needed',
                'lead_pipeline_master.followup_date',
                'lead_pipeline_master.color',
                'lead_pipeline_master.icon',
                'lead_pipeline_master.created_at',
                'lead_pipeline_master.company_id',
                DB::raw('COUNT(lead_master.lead_id) as status_count')

            )
                ->leftJoin('lead_master', function ($join) use ($employee, $filterEmpId) {
                    $join->on('lead_master.status', '=', 'lead_pipeline_master.pipeline_id')
                        ->where('lead_master.iCustomerId', $employee->company_id)
                        ->where('lead_master.isDelete', 0);

                    // ✅ Add this if not admin
                    if ($employee->isCompanyAdmin == 0) {
                        $join->where('lead_master.employee_id', $employee->emp_id);
                    } elseif ($filterEmpId) {
                        $join->where('lead_master.employee_id', $filterEmpId);
                    }
                })
                ->where('lead_pipeline_master.company_id', $employee->company_id)
                ->whereNotIn('lead_pipeline_master.slugname', ['deal-done', 'deal-cancel'])
                ->groupBy(

                    'lead_pipeline_master.pipeline_id',
                    'lead_pipeline_master.pipeline_name',
                    'lead_pipeline_master.slugname',
                    'lead_pipeline_master.admin',
                    'lead_pipeline_master.followup_needed',
                    'lead_pipeline_master.followup_date',
                    'lead_pipeline_master.color',
                    'lead_pipeline_master.icon',
                    'lead_pipeline_master.created_at',
                    'lead_pipeline_master.company_id'

                );

            $piplineDones = LeadPipeline::select(

                'lead_pipeline_master.pipeline_id',
                'lead_pipeline_master.pipeline_name',
                'lead_pipeline_master.slugname',
                'lead_pipeline_master.admin',
                'lead_pipeline_master.followup_needed',
                'lead_pipeline_master.followup_date',
                'lead_pipeline_master.color',
                'lead_pipeline_master.icon',
                'lead_pipeline_master.created_at',
                'lead_pipeline_master.company_id',
                DB::raw('COUNT(deal_done.lead_id) as status_count')

            )
                ->leftJoin('deal_done', function ($join) use ($employee, $filterEmpId) {
                    $join->on('deal_done.status', '=', 'lead_pipeline_master.pipeline_id')
                        ->where('deal_done.iCustomerId', $employee->company_id)
                        ->where('deal_done.isDelete', 0);

                    // ✅ Add this if not admin
                    if ($employee->isCompanyAdmin == 0) {
                        $join->where('deal_done.employee_id', $employee->emp_id);
                    } elseif ($filterEmpId) {
                        $join->where('deal_done.employee_id', $filterEmpId);
                    }
                })
                ->where('lead_pipeline_master.company_id', $employee->company_id)
                ->whereIn('lead_pipeline_master.slugname', ['deal-done'])
                ->groupBy(

                    'lead_pipeline_master.pipeline_id',
                    'lead_pipeline_master.pipeline_name',
                    'lead_pipeline_master.slugname',
                    'lead_pipeline_master.admin',
                    'lead_pipeline_master.followup_needed',
                    'lead_pipeline_master.followup_date',
                    'lead_pipeline_master.color',
                    'lead_pipeline_master.icon',
                    'lead_pipeline_master.created_at',
                    'lead_pipeline_master.company_id'

                );

            $piplineCancels = LeadPipeline::select(

                'lead_pipeline_master.pipeline_id',
                'lead_pipeline_master.pipeline_name',
                'lead_pipeline_master.slugname',
                'lead_pipeline_master.admin',
                'lead_pipeline_master.followup_needed',
                'lead_pipeline_master.followup_date',
                'lead_pipeline_master.color',
                'lead_pipeline_master.icon',
                'lead_pipeline_master.created_at',
                'lead_pipeline_master.company_id',
                DB::raw('COUNT(deal_cancel.lead_id) as status_count')

            )
                ->leftJoin('deal_cancel', function ($join) use ($employee, $filterEmpId) {
                    $join->on('deal_cancel.status', '=', 'lead_pipeline_master.pipeline_id')
                        ->where('deal_cancel.iCustomerId', $employee->company_id)
                        ->where('deal_cancel.isDelete', 0);

                    // ✅ Add this if not admin
                    if ($employee->isCompanyAdmin == 0) {
                        $join->where('deal_cancel.employee_id', $employee->emp_id);
                    } elseif ($filterEmpId) {
                        $join->where('deal_cancel.employee_id', $filterEmpId);
                    }
                })
                ->where('lead_pipeline_master.company_id', $employee->company_id)
                ->whereIn('lead_pipeline_master.slugname', ['deal-cancel'])
                ->groupBy(

                    'lead_pipeline_master.pipeline_id',
                    'lead_pipeline_master.pipeline_name',
                    'lead_pipeline_master.slugname',
                    'lead_pipeline_master.admin',
                    'lead_pipeline_master.followup_needed',
                    'lead_pipeline_master.followup_date',
                    'lead_pipeline_master.color',
                    'lead_pipeline_master.icon',
                    'lead_pipeline_master.created_at',
                    'lead_pipeline_master.company_id'

                );

            $pipeline = $pipline->union($piplineDones)
                ->union($piplineCancels)
                ->orderBy('created_at', 'desc')
                ->get();
    
            
            //Today and Overdua Followup
              if ($filterEmpId) {
                    $allLeads = LeadMaster::where([
                        'lead_master.iCustomerId' => $employee->company_id,
                        'lead_master.employee_id' => $filterEmpId,
                    ])
                        ->where(['iStatus' => 1, 'isDelete' => 0])
                        ->get();
              } elseif($employee->role_id == '3')
                {
                    //Today and Overdua Followup
                    $allLeads = LeadMaster::where([
                        // 'iemployeeId', $employee->company_id
                        'lead_master.iCustomerId' => $employee->company_id,
                        'lead_master.employee_id' => $employee->emp_id
                    ])
                        ->where(['iStatus' => 1, 'isDelete' => 0])
                        ->get();
                        
                }else{
                    
                    $allLeads = LeadMaster::where([
                        // 'iemployeeId', $employee->company_id
                        'lead_master.iCustomerId' => $employee->company_id,
                    ])
                        ->where(['iStatus' => 1, 'isDelete' => 0])
                        ->get();
                }

            // Today's follow-ups
            $todays_followup = $allLeads->filter(function ($lead) {
                try {
                    if (!$lead->next_followup_date) return false;
                    $date = \Carbon\Carbon::createFromFormat('d-m-Y h:i A', trim($lead->next_followup_date));
                    return $date->isToday();
                } catch (\Exception $e) {
                    return false;
                }
            });

            // Overdue follow-ups
            $overdue_followup = $allLeads->filter(function ($lead) {
                try {
                    if (!$lead->next_followup_date) return false;
                    $date = \Carbon\Carbon::createFromFormat('d-m-Y h:i A', trim($lead->next_followup_date));
                    return $date->lt(today());
                } catch (\Exception $e) {
                    return false;
                }
            });

            return response()->json([
                'success' => true,
                'message' => 'Lead pipeline fetched successfully',
                'data' => $pipeline,
                'dashboard' => [
                    'followups_count'   => $todays_followup->count(),
                    'overdue_count'   => $overdue_followup->count(),
                    // null when there is nothing to show on the dashboard
                    'subscription_warning'    => SubscriptionAlert::warningFor($employee->company_id),
                    'expired_companies_count' => SubscriptionAlert::expiredCountFor($employee->company_id),
                ],

            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch lead pipeline',
                'error' => $th->getMessage(),
            ], 500);
        }
    }


    public function lead_pipeline_create(Request $request)
    {
        try {

            $employee = Auth::guard('employee_api')->user();
            if (!$employee) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access',
                ], 401);
            }

            $request->validate([
                'pipeline_name' => 'required',
                'followup_needed' => 'required',
                'color' => 'required|',
            ]);

            $data = $request->only([
                'pipeline_name',
                'followup_needed',
                'color'
            ]);
            $data['admin'] = 0;
            $data['company_id'] = $employee->company_id;
            $data['slugname'] = Str::slug($data['pipeline_name']);
            $data['created_at'] = now();

            $pipeline = LeadPipeline::create($data);

            return response()->json([
                'success' => true,
                'message' => 'Lead pipeline created successfully',
                'pipeline' => $pipeline
            ], 201);
        } catch (ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create lead pipeline',
                'error' => $th->getMessage(),
            ], 500);
        }
    }

    public function lead_pipeline_edit(Request $request)
    {
        try {
            $employee = Auth::guard('employee_api')->user();
            if (!$employee) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access',
                ], 401);
            }

            $request->validate([
                'pipeline_id' => 'required|integer|exists:lead_pipeline_master,pipeline_id',
            ]);

            $pipeline = LeadPipeline::where('pipeline_id', $request->pipeline_id)->first();

            return response()->json([
                'success' => true,
                'message' => 'Pipeline fetched successfully',
                'data' => $pipeline,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch pipeline',
                'error' => $th->getMessage(),
            ], 500);
        }
    }

    public function lead_pipeline_update(Request $request)
    {
        try {
            $employee = Auth::guard('employee_api')->user();
            if (!$employee) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access',
                ], 401);
            }

            $request->validate([
                'pipeline_id' => 'required|integer|exists:lead_pipeline_master,pipeline_id',
                'pipeline_name' => 'required|string|max:255',
                'followup_needed' => 'required',
                'color' => 'required|string|max:20',
            ]);

            $pipeline = LeadPipeline::find($request->pipeline_id);

            $pipeline->update([
                'pipeline_name' => $request->pipeline_name,
                'slugname' => Str::slug($request->pipeline_name),
                'followup_needed' => $request->followup_needed,
                'company_id' => $employee->company_id,
                'color' => $request->color,
                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pipeline updated successfully',
                'data' => $pipeline,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update pipeline',
                'error' => $th->getMessage(),
            ], 500);
        }
    }

    public function lead_pipeline_delete(Request $request)
    {
        try {
            $employee = Auth::guard('employee_api')->user();
            if (!$employee) {
                return response()->json(['success' => false, 'message' => 'Unauthorized access'], 401);
            }

            $request->validate([
                'pipeline_id' => 'required|integer|exists:lead_pipeline_master,pipeline_id',
            ]);

            $pipeline = LeadPipeline::find($request->pipeline_id);
            $pipeline->delete();

            return response()->json([
                'success' => true,
                'message' => 'Pipeline deleted successfully',
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete pipeline',
                'error' => $th->getMessage(),
            ], 500);
        }
    }
}
