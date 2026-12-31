@if (optional(Auth::guard('web')->user())->role_id == 1)
    @php
        $homeUrl = route('home');
        $menu = [
            'Overview' => [
                ['Dashboard', 'home', ['home'], 'fa-gauge-high'],
            ],
            'Companies' => [
                ['Company Client Master', 'company-client.index', ['company-client.*'], 'fa-building'],
                ['Joining Requests', 'joining_requests.index', ['joining_requests.*'], 'fa-user-plus'],
                ['Expired Subscriptions', 'reports.subscription.expired', ['reports.subscription.expired'], 'fa-calendar-xmark'],
            ],
            'Setup' => [
                ['Plan Master', 'plan.index', ['plan.*'], 'fa-tags'],
                ['State Master', 'state.index', ['state.*'], 'fa-location-dot'],
                ['label' => 'Templates', 'id' => 'adminTemplates', 'icon' => 'fa-file-lines', 'items' => [
                    ['Quotation Template', 'admin.quotations.templates', ['admin.quotations.*']],
                    ['Invoice Template', 'admin.invoice.templates', ['admin.invoice.*']],
                    ['Performa Invoice Template', 'admin.performa_invoice.templates', ['admin.performa_invoice.*']],
                ]],
            ],
        ];
    @endphp
    @include('common.menu')
@else
    @include('common.client_sidebar')
@endif
