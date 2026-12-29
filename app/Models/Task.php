<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $table = 'tasks';

    public const VIEWS = [
        'open' => 'Pending',
        'today' => 'Due today',
        'overdue' => 'Overdue',
        'completed' => 'Completed',
        'all' => 'All',
    ];

    protected $fillable = [
        'company_id',
        'title',
        'description',
        'status',
        'assigned_employee_id',
        'created_by_employee_id',
        'due_date',
    ];

    public static function isManagedBy(Employee $user): bool
    {
        return (int) $user->role_id === 2;
    }

    /** Company admins see every company task, employees only their own. */
    public function scopeVisibleTo($query, Employee $user)
    {
        $query->where('tasks.company_id', $user->company_id);

        if (!self::isManagedBy($user)) {
            $query->where('tasks.assigned_employee_id', $user->emp_id);
        }
    }

    /** Optional emp_id, from_date and to_date (created date) filters. */
    public function scopeMatching($query, array $filters)
    {
        $query
            ->when($filters['emp_id'] ?? null, fn ($q, $id) => $q->where('tasks.assigned_employee_id', $id))
            ->when($filters['from_date'] ?? null, fn ($q, $date) => $q->whereDate('tasks.created_at', '>=', $date))
            ->when($filters['to_date'] ?? null, fn ($q, $date) => $q->whereDate('tasks.created_at', '<=', $date));
    }

    /** One of the keys in VIEWS. */
    public function scopeView($query, string $view)
    {
        if ($view === 'all') {
            return;
        }

        $query->where('tasks.status', $view === 'completed' ? 'completed' : 'pending');

        if ($view === 'today') {
            $query->where('tasks.due_date', today()->toDateString());
        } elseif ($view === 'overdue') {
            $query->where('tasks.due_date', '<', today()->toDateString());
        }
    }

    public function assignedEmployee()
    {
        return $this->belongsTo(Employee::class, 'assigned_employee_id', 'emp_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(Employee::class, 'created_by_employee_id', 'emp_id');
    }
}
