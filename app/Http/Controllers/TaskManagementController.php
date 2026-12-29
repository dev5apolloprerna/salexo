<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Support\TaskSummary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class TaskManagementController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::guard('web_employees')->user();

        $filters = $request->validate([
            'view' => ['nullable', Rule::in(array_keys(Task::VIEWS))],
            'emp_id' => ['nullable', 'integer'],
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date'],
        ]);

        $view = $filters['view'] ?? 'open';
        $isCompanyAdmin = Task::isManagedBy($user);
        $employees = $isCompanyAdmin ? TaskSummary::assignees($user) : collect();

        $tasksQuery = Task::visibleTo($user)->matching($filters);
        $counts = TaskSummary::counts($tasksQuery);

        $tasks = $tasksQuery
            ->with(['assignedEmployee:emp_id,emp_name', 'createdBy:emp_id,emp_name'])
            ->view($view)
            ->when(
                in_array($view, ['completed', 'all'], true),
                fn ($query) => $query->latest('updated_at')->latest('id'),
                fn ($query) => $query->orderByRaw('due_date IS NULL, due_date ASC')->orderBy('id')
            )
            ->paginate(20)
            ->withQueryString();

        return view('company_client.tasks.index', compact(
            'employees', 'tasks', 'isCompanyAdmin', 'counts', 'view', 'filters'
        ));
    }

    public function store(Request $request)
    {
        $user = Auth::guard('web_employees')->user();
        abort_unless((int) $user->role_id === 2, 403);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assigned_employee_id' => [
                'required',
                Rule::exists('employee_master', 'emp_id')->where(function ($query) use ($user) {
                    return $query->where('company_id', $user->company_id)
                        ->where('isDelete', 0);
                }),
            ],
            'status' => 'required|in:pending,completed',
            'due_date' => 'nullable|date',
        ]);

        $data['company_id'] = $user->company_id;
        $data['created_by_employee_id'] = $user->emp_id;

        Task::create($data);

        return redirect()->back(302, [], route('task.management'))->with('success', 'Task assigned.');
    }

    public function updateStatus(Task $task)
    {
        $user = Auth::guard('web_employees')->user();

        $isCompanyAdmin = (int) $user->role_id === 2;
        $isAssignedEmployee = $task->assigned_employee_id == $user->emp_id;

        abort_unless(
            $task->company_id == $user->company_id
                && ($isCompanyAdmin || ($isAssignedEmployee && $task->status === 'pending')),
            403
        );


// Employees may complete their own pending tasks. Only company admins can
        // move a completed task back to pending.
        $task->status = $isCompanyAdmin && $task->status === 'completed'
            ? 'pending'
            : 'completed';
        $task->save();

        return redirect()->back(302, [], route('task.management'))->with('success', 'Task status updated.');
    }

    public function destroy(Task $task)
    {
        $user = Auth::guard('web_employees')->user();
        abort_unless(
            (int) $user->role_id === 2 && $task->company_id == $user->company_id,
            403
        );

        $task->delete();

        return redirect()->back(302, [], route('task.management'))->with('success', 'Task deleted successfully.');
    }
}
