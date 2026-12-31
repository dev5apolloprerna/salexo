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
        $updates = self::lastUpdates($companyId);

        $employees = Employee::where('company_id', $companyId)
            ->where('isDelete', 0)
            ->orderByDesc('isCompanyAdmin')
            ->orderBy('emp_name')
            ->get(['emp_id', 'emp_name', 'emp_mobile', 'isCompanyAdmin', 'iStatus', 'last_login'])
            ->each(function ($employee) use ($totals, $updates) {
                $row = $totals->get($employee->emp_id);
                $employee->lead_count = (int) ($row->total_leads ?? 0);
                $employee->last_lead_at = $row->last_lead_at ?? null;
                $employee->last_lead_update_at = $updates->get($employee->emp_id);
            });

        // Leads from integrations or from employees who have since been deleted.
        $employeeIds = $employees->pluck('emp_id')->all();
        $others = $totals->except($employeeIds);

        return [
            'employees' => $employees,
            'otherLeads' => (int) $others->sum('total_leads'),
            'otherLastLeadAt' => $others->max('last_lead_at'),
            'otherLastLeadUpdateAt' => $updates->except($employeeIds)->max(),
            'totalLeads' => (int) $totals->sum('total_leads'),
            'lastLeadAt' => $totals->max('last_lead_at'),
        ];
    }

    /**
     * Latest lead update by each employee, as emp_id => date.
     *
     * Follow-ups are dated only in lead_history, and edits only in the lead's
     * updated_at. An edit does not record its editor, so it counts for the
     * employee the lead is assigned to.
     */
    private static function lastUpdates(int $companyId)
    {
        $updates = DB::table('lead_history')
            ->selectRaw('followup_by as emp_id, MAX(created_at) as last_at')
            ->where('iCustomerId', $companyId)
            ->where('isDelete', 0)
            ->whereNotIn('followup_by', ['', '0']) // 0 is the note saved with a new lead
            ->groupBy('followup_by');

        foreach (self::TABLES as $table) {
            $updates->unionAll(DB::table($table)
                ->selectRaw('employee_id as emp_id, MAX(updated_at) as last_at')
                ->where('iCustomerId', $companyId)
                ->where('isDelete', 0)
                ->whereColumn('updated_at', '>', 'created_at') // imports set both when the lead is added
                ->groupBy('employee_id'));
        }

        return DB::query()->fromSub($updates, 'updates')
            ->selectRaw('emp_id, MAX(last_at) as last_update_at')
            ->groupBy('emp_id')
            ->pluck('last_update_at', 'emp_id');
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