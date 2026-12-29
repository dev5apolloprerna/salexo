<?php

namespace App\Support;

use App\Models\Employee;
use App\Models\Task;

/**
 * Task counts and lists shown on the company and employee dashboards.
 */
class TaskSummary
{
    public const LIST_LIMIT = 6;

    /**
     * Company admins get the whole company, employees get only their own tasks.
     * The filters are the same ones the dashboard uses for its lead counts.
     */
    public static function for(Employee $user, array $filters = []): array
    {
        $isAdmin = Task::isManagedBy($user);
        $tasks = Task::visibleTo($user)->matching($filters);

        return [
            'isAdmin' => $isAdmin,
            'counts' => self::counts($tasks),
            'openTasks' => (clone $tasks)
                ->with(['assignedEmployee:emp_id,emp_name'])
                ->view('open')
                ->orderByRaw('due_date IS NULL, due_date ASC')
                ->orderBy('id')
                ->limit(self::LIST_LIMIT)
                ->get(),
            'workload' => $isAdmin ? self::workload($tasks) : collect(),
            'assignees' => $isAdmin ? self::assignees($user) : collect(),
        ];
    }

    /** Totals for each view in Task::VIEWS, from a single query. */
    public static function counts($tasks): array
    {
        $today = today()->toDateString();

        $row = (clone $tasks)->toBase()->selectRaw(
            "COUNT(*) as total,
            COALESCE(SUM(status = 'pending'), 0) as open_total,
            COALESCE(SUM(status = 'completed'), 0) as completed_total,
            COALESCE(SUM(status = 'pending' AND due_date = ?), 0) as today_total,
            COALESCE(SUM(status = 'pending' AND due_date < ?), 0) as overdue_total",
            [$today, $today]
        )->first();

        return [
            'open' => (int) $row->open_total,
            'today' => (int) $row->today_total,
            'overdue' => (int) $row->overdue_total,
            'completed' => (int) $row->completed_total,
            'all' => (int) $row->total,
        ];
    }

    /** Employees a company admin can assign work to. */
    public static function assignees(Employee $user)
    {
        return Employee::where('company_id', $user->company_id)
            ->where('isDelete', 0)
            ->orderBy('emp_name')
            ->get(['emp_id', 'emp_name']);
    }

    /** Open and overdue tasks per employee, busiest first. */
    private static function workload($tasks)
    {
        return (clone $tasks)->toBase()
            ->join('employee_master', 'employee_master.emp_id', '=', 'tasks.assigned_employee_id')
            ->where('tasks.status', 'pending')
            ->selectRaw(
                'employee_master.emp_id, employee_master.emp_name, COUNT(*) as open_total,
                SUM(CASE WHEN tasks.due_date < ? THEN 1 ELSE 0 END) as overdue_total',
                [today()->toDateString()]
            )
            ->groupBy('employee_master.emp_id', 'employee_master.emp_name')
            ->orderByDesc('open_total')
            ->orderBy('employee_master.emp_name')
            ->limit(self::LIST_LIMIT)
            ->get();
    }
}
