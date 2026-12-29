<?php

namespace App\Support;

use App\Models\Employee;
use Illuminate\Support\Facades\DB;

/**
 * Lead totals for the super admin company list and its employee popup.
 *
 * A lead moves from lead_master to deal_done or deal_cancel when it closes,
 * so every total has to cover all three tables.
 */
class CompanyLeadSummary
{
    private const TABLES = ['lead_master', 'deal_done', 'deal_cancel'];

    /** total_leads and last_lead_at for each company, keyed by company id. */
    public static function forCompanies($companyIds)
    {
        return self::totals('iCustomerId', collect($companyIds)->all())->keyBy('iCustomerId');
    }

    /** Employees of one company with their own lead totals, and the company total. */
    public static function forEmployees(int $companyId): array
    {
        $totals = self::totals('iEnterBy', [$companyId])->keyBy('iEnterBy');

        $employees = Employee::where('company_id', $companyId)
            ->where('isDelete', 0)
            ->orderByDesc('isCompanyAdmin')
            ->orderBy('emp_name')
            ->get(['emp_id', 'emp_name', 'emp_mobile', 'isCompanyAdmin', 'iStatus', 'last_login'])
            ->each(function ($employee) use ($totals) {
                $row = $totals->get($employee->emp_id);
                $employee->lead_count = (int) ($row->total_leads ?? 0);
                $employee->last_lead_at = $row->last_lead_at ?? null;
            });

        // Leads from integrations or from employees who have since been deleted.
        $others = $totals->except($employees->pluck('emp_id')->all());

        return [
            'employees' => $employees,
            'otherLeads' => (int) $others->sum('total_leads'),
            'otherLastLeadAt' => $others->max('last_lead_at'),
            'totalLeads' => (int) $totals->sum('total_leads'),
            'lastLeadAt' => $totals->max('last_lead_at'),
        ];
    }

    private static function totals(string $groupBy, array $companyIds)
    {
        $leads = null;

        foreach (self::TABLES as $table) {
            $query = DB::table($table)
                ->selectRaw("$groupBy, COUNT(*) as leads, MAX(created_at) as last_at")
                ->whereIn('iCustomerId', $companyIds)
                ->where('isDelete', 0)
                ->groupBy($groupBy);

            $leads = $leads ? $leads->unionAll($query) : $query;
        }

        return DB::query()->fromSub($leads, 'leads')
            ->selectRaw("$groupBy, SUM(leads) as total_leads, MAX(last_at) as last_lead_at")
            ->groupBy($groupBy)
            ->get();
    }
}
