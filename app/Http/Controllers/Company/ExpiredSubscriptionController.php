<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Support\SubscriptionAlert;
use Illuminate\Support\Facades\Auth;

class ExpiredSubscriptionController extends Controller
{
    /**
     * Companies whose subscription has expired. Apollo login only.
     */
    public function index()
    {
        $employee = Auth::guard('web_employees')->user();

        $dashboardUrl = $employee->role_id == 3 ? route('employee.home') : route('userhome');

        if (!SubscriptionAlert::canViewExpiredCompanies($employee->company_id)) {
            return redirect($dashboardUrl)->with('error', 'You do not have permission to view this page.');
        }

        $companies = SubscriptionAlert::expiredCompaniesQuery()->paginate(config('app.per_page'));

        return view('company_client.expired_subscriptions', compact('companies', 'dashboardUrl'));
    }
}
