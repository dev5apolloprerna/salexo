@extends('auth.layouts.desk')
@section('title', 'Request sent')

@section('content')
    <h1>Request sent</h1>
    @if (Auth::guard('web')->check())
        <p class="auth-lead">The company is now in the joining requests list.</p>
        <a class="auth-submit is-link" href="{{ route('joining_requests.index') }}#requests">See joining requests</a>
    @else
        <p class="auth-lead">Thank you. We have your company details and will contact you to set up your account.</p>
        <a class="auth-submit is-link" href="{{ route('front.index') }}">Back to website</a>
    @endif
@endsection
