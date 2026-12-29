@if (($expiredCompaniesCount ?? null) !== null)
    <div class="col-md-4">
        <a href="{{ route('clients.reports.expired_subscriptions') }}">
            <div class="card  text-center p-3 text-white" style="background:#c0504d;">
                <div class="card-title">
                    <h5>Expired Subscriptions</h5>
                </div>
                <div class="icon-box">
                    <i class="fa-solid fa-building-circle-xmark"></i>
                </div>

                <div class="card-foot d-flex justify-content-between">
                    <div class="col-lg-6 enter-btn">
                        View
                    </div>
                    <div class="col-lg-6">
                        {{ $expiredCompaniesCount }}
                    </div>
                </div>
            </div>
        </a>
    </div>
@endif
