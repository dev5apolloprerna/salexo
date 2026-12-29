@if (!empty($subscriptionWarning))
    <div class="alert alert-{{ $subscriptionWarning['is_expired'] ? 'danger' : 'warning' }} alert-dismissible alert-label-icon fade show" role="alert">
        <i class="ri-alert-line label-icon"></i>
        <strong>{{ $subscriptionWarning['is_expired'] ? 'Subscription expired!' : 'Subscription expiring soon!' }}</strong>
        {{ $subscriptionWarning['message'] }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
