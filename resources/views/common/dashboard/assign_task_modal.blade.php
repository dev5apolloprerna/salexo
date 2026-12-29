{{-- Assign task form. Needs: $assignees. Optional: $assignTo (preselected emp_id) --}}
@php $taskErrors = $errors->hasAny(['title', 'assigned_employee_id', 'due_date', 'description']); @endphp
<div class="modal fade sxd-modal" id="assignTaskModal" tabindex="-1" aria-labelledby="assignTaskTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('tasks.store') }}" class="modal-content" id="assignTaskForm">
            @csrf
            <input type="hidden" name="status" value="pending">
            <div class="modal-header">
                <h2 class="modal-title" id="assignTaskTitle">Assign task</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label" for="task_title">Task</label>
                    <input type="text" name="title" id="task_title" maxlength="255" required value="{{ old('title') }}"
                        class="form-control @error('title') is-invalid @enderror">
                    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-sm-7">
                        <label class="form-label" for="task_employee">Assign to</label>
                        <select name="assigned_employee_id" id="task_employee" required
                            class="form-select @error('assigned_employee_id') is-invalid @enderror">
                            <option value="">Select employee</option>
                            @foreach ($assignees as $person)
                                <option value="{{ $person->emp_id }}" {{ (string) old('assigned_employee_id', $assignTo ?? '') === (string) $person->emp_id ? 'selected' : '' }}>{{ $person->emp_name }}</option>
                            @endforeach
                        </select>
                        @error('assigned_employee_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-sm-5">
                        <label class="form-label" for="task_due">Due date (optional)</label>
                        <input type="date" name="due_date" id="task_due" value="{{ old('due_date') }}"
                            class="form-control @error('due_date') is-invalid @enderror">
                        @error('due_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div>
                    <label class="form-label" for="task_description">Details (optional)</label>
                    <textarea name="description" id="task_description" rows="3" class="form-control">{{ old('description') }}</textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn sxd-btn-line" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn sxd-btn">Assign task</button>
            </div>
        </form>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var modal = document.getElementById('assignTaskModal');
        modal.addEventListener('shown.bs.modal', function () { document.getElementById('task_title').focus(); });
        // Stops a double click from creating the task twice.
        document.getElementById('assignTaskForm').addEventListener('submit', function () {
            this.querySelector('[type=submit]').disabled = true;
        });
        @if ($taskErrors)
            bootstrap.Modal.getOrCreateInstance(modal).show();
        @endif
    });
</script>
