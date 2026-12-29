<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Support\SubscriptionAlert;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class SubscriptionApiController extends Controller
{
    /**
     * Companies whose subscription has expired. Apollo login only.
     */
    public function expired_list()
    {
        try {
            $employee = Auth::guard('employee_api')->user();
            if (!$employee) {
                return response()->json(['success' => false, 'message' => 'Unauthorized access'], 401);
            }

            if (!SubscriptionAlert::canViewExpiredCompanies($employee->company_id)) {
                return response()->json(['success' => false, 'message' => 'Access denied'], 403);
            }

            $companies = SubscriptionAlert::expiredCompaniesQuery()->get()->map(function ($company) {
                return [
                    'company_id'        => $company->company_id,
                    'company_name'      => $company->company_name,
                    'expiry_date'       => Carbon::parse($company->subscription_end_date)->format('d-m-Y'),
                    'days_since_expiry' => SubscriptionAlert::daysSinceExpiry($company->subscription_end_date),
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Expired subscription list fetched successfully',
                'count'   => $companies->count(),
                'data'    => $companies,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch expired subscription list',
                'error'   => $th->getMessage(),
            ], 500);
        }
    }
}
