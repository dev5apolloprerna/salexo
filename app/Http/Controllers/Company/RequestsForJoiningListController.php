<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\RequestForJoining;
use App\Models\State;
use App\Models\Plan;

use Illuminate\Http\Request;

class RequestsForJoiningListController extends Controller
{
    public function index(Request $request)
    {
        try {

            $datas = RequestForJoining::with(['state', 'plan'])
                ->where(['iStatus' => 1, 'isDeleted' => 0])
                ->orderByDesc('company_id')
                ->paginate(config('app.per_page'));

            // id => name for the form, so the saved state and plan are the real ids
            $states = State::where(['iStatus' => 1, 'isDelete' => 0])->orderBy('stateName')->pluck('stateName', 'stateId');
            $activePlans = Plan::where(['iStatus' => 1, 'isDelete' => 0])->get();
            $plans = $activePlans->pluck('plan_name', 'plan_id');
            $planDetails = $activePlans->keyBy('plan_id')->map(fn ($plan) => [
                'amount' => $plan->plan_amount,
                'days' => $plan->plan_days,
            ]);

            return view('request_for_joining.index', compact('datas', 'states', 'plans', 'planDetails'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
}
