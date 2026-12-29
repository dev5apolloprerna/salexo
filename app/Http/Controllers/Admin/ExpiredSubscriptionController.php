<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\SubscriptionAlert;

class ExpiredSubscriptionController extends Controller
{
    /**
     * Companies whose subscription has expired. Super admin only.
     */
    public function index()
    {
        $companies = SubscriptionAlert::expiredCompaniesQuery()->paginate(config('app.per_page'));

        return view('admin.reports.expired_subscriptions', compact('companies'));
    }
}
