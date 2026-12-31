@php
    $menuUser = Auth::guard('web_employees')->user();
    $company_id = $menuUser->company_id;
    $roleid = $menuUser->role_id;

    $homeUrl = match ((int) $roleid) {
        1 => route('home'),
        2 => route('userhome'),
        3 => route('employee.home'),
        default => '#',
    };

    // Each link is [label, route to open, routes that mark it as current, icon].
    // A link with 'items' opens a sub menu instead.
    if ($roleid == 2) {
        $billing = [
            ['Quotation', 'quotation.index', ['quotation.*', 'quotationdetails.*'], 'fa-file-lines'],
        ];
        if ($company_id == 5) {
            $billing[] = ['Invoice', 'invoice.index', ['invoice.*', 'invoicedetails.*'], 'fa-file-invoice'];
            $billing[] = ['Performa Invoice', 'performainvoice.index', ['performainvoice.*', 'performainvoicedetails.*'], 'fa-file-invoice-dollar'];
        }
        $billing[] = ['Party Master', 'party.index', ['party.*'], 'fa-users'];

        $reports = [
            ['ROI Report', 'clients.reports.roi_report', ['clients.reports.roi_report', 'clients.reports.lead_found_detail', 'clients.reports.lead_converted_detail']],
            ['User Performance', 'clients.reports.emp_performance', ['clients.reports.emp_performance', 'clients.reports.lead_generated_detail', 'clients.reports.lead_given_detail']],
            ['Lead Analysis', 'clients.reports.emp_lead_analysis', ['clients.reports.emp_lead_analysis', 'clients.reports.lead_analysis_detail']],
            ['Lead Cancel Analysis', 'clients.reports.emp_lead_cancel_analysis', ['clients.reports.emp_lead_cancel_analysis', 'clients.reports.lead_cancel_analysis_detail']],
            ['Employee Analysis Report', 'clients.reports.emp_analysis_report', ['clients.reports.emp_analysis_report']],
            ['Lead Source Report', 'clients.reports.lead_source_report', ['clients.reports.lead_source_report']],
        ];
        if ($company_id == 32) {
            $reports[] = ['Meeting Done Report', 'clients.reports.meeting_done', ['clients.reports.meeting_done']];
        }

        $menu = [
            'Daily work' => [
                ['Dashboard', 'userhome', ['userhome', 'clients.todays_followup', 'clients.over_due_followup'], 'fa-gauge-high'],
                ['label' => 'Lead Entry', 'id' => 'leadEntry', 'icon' => 'fa-bullseye', 'items' => [
                    ['Lead List', 'leads.index', ['leads.index', 'leads.edit', 'leads.done', 'leads.cancel', 'leads.lead_history']],
                    ['Add Lead', 'leads.create', ['leads.create']],
                    ['CSV Upload', 'lead.csvupload.index', ['lead.csvupload.index']],
                ]],
                ['Task Management', 'task.management', ['task.management'], 'fa-list-check'],
                ['Calendar', 'clients.calender.index', ['clients.calender.index'], 'fa-calendar-days'],
            ],
            'Billing' => $billing,
            'Reports and setup' => [
                ['label' => 'Reports', 'id' => 'Reports', 'icon' => 'fa-chart-line', 'items' => $reports],
                ['label' => 'Lead Master', 'id' => 'leadMaster', 'icon' => 'fa-sliders', 'items' => [
                    ['Lead Source', 'lead-source.index', ['lead-source.index']],
                    ['Lead Cancel Reason', 'lead-cancel-reason.index', ['lead-cancel-reason.index']],
                    ['Lead Pipeline', 'lead-pipeline.index', ['lead-pipeline.index']],
                    ['Service Master', 'service.index', ['service.index']],
                    ['UDF Master', 'udf.index', ['udf.index']],
                ]],
                ['User Master', 'employee.index', ['employee.index', 'employee.create', 'employee.edit'], 'fa-id-badge'],
                ['Year Master', 'year.index', ['year.*'], 'fa-calendar-check'],
            ],
        ];
    } else {
        $menu = [
            'Daily work' => [
                ['Dashboard', 'employee.home', ['employee.home', 'employee.status', 'employee.followup_detail'], 'fa-gauge-high'],
                ['Lead List', 'employee.leads.index', ['employee.leads.index', 'employee.leads.edit', 'employee.leads.cancel', 'employee.leads.done'], 'fa-bullseye'],
                ['Add Lead', 'employee.leads.create', ['employee.leads.create'], 'fa-circle-plus'],
                ['Task Management', 'task.management', ['task.management'], 'fa-list-check'],
                ['Calendar', 'employee.calender.index', ['employee.calender.index'], 'fa-calendar-days'],
            ],
        ];
    }
@endphp

@include('common.menu')
