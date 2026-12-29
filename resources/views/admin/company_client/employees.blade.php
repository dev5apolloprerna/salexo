{{-- Popup body. Needs: $company, $employees, $otherLeads, $otherLastLeadAt, $totalLeads, $lastLeadAt --}}
@php
    $date = fn ($value) => \Carbon\Carbon::parse($value);
@endphp

<div class="sxd-facts sxd-people-facts">
    <div>
        <span>Employees</span>
        <strong>{{ $employees->count() }}</strong>
    </div>
    <div>
        <span>Last lead entry</span>
        <strong>{{ $lastLeadAt ? $date($lastLeadAt)->format('d-m-Y h:i A') : '-' }}</strong>
    </div>
    <div>
        <span>Total leads</span>
        <strong>{{ number_format($totalLeads) }}</strong>
    </div>
</div>

<div class="sxd-table-wrap">
    <table class="sxd-table">
        <thead>
            <tr>
                <th>Employee</th>
                <th>Last login</th>
                <th>Last lead entry</th>
                <th class="is-num">Lead count</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($employees as $employee)
                <tr>
                    <td>
                        <div class="sxd-person">
                            @include('common.dashboard.avatar', ['id' => $employee->emp_id, 'name' => (string) $employee->emp_name])
                            <div>
                                <strong>{{ $employee->emp_name }}</strong>
                                @if ($employee->isCompanyAdmin)<span class="sxd-tag">Admin</span>@endif
                                @if (!$employee->iStatus)<span class="sxd-tag is-off">Inactive</span>@endif
                                <div class="sxd-muted">{{ $employee->emp_mobile }}</div>
                            </div>
                        </div>
                    </td>
                    @foreach ([['Last login', $employee->last_login, 'No login recorded'], ['Last lead entry', $employee->last_lead_at, 'No leads yet']] as [$label, $value, $none])
                        <td class="is-date" data-label="{{ $label }}">
                            @if ($value)
                                {{ $date($value)->format('d-m-Y h:i A') }}
                                <div class="sxd-muted">{{ $date($value)->diffForHumans() }}</div>
                            @else
                                <span class="sxd-muted">{{ $none }}</span>
                            @endif
                        </td>
                    @endforeach
                    <td class="is-num"><strong>{{ number_format($employee->lead_count) }}</strong></td>
                </tr>
            @empty
                <tr><td colspan="4" class="sxd-empty-cell">This company has no employees yet.</td></tr>
            @endforelse

            @if ($otherLeads > 0)
                <tr>
                    <td colspan="2">
                        <strong>Other leads</strong>
                        <div class="sxd-muted">From integrations or deleted employees</div>
                    </td>
                    <td class="is-date" data-label="Last lead entry">{{ $otherLastLeadAt ? $date($otherLastLeadAt)->format('d-m-Y h:i A') : '-' }}</td>
                    <td class="is-num"><strong>{{ number_format($otherLeads) }}</strong></td>
                </tr>
            @endif
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3">Total lead count</th>
                <td class="is-num">{{ number_format($totalLeads) }}</td>
            </tr>
        </tfoot>
    </table>
</div>
