@extends('auth.layouts.desk', ['audience' => 'admin'])
@section('title', 'Admin sign in')
@section('preview') @include('auth.includes.preview_companies') @endsection

@section('content')
    <h1>Admin sign in</h1>
    <p class="auth-lead">For Salexo administrators only.</p>

    @include('auth.includes.messages')

    <form method="POST" action="{{ route('admin.login.post') }}">
        @csrf

        <div class="auth-field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="name@company.com" required
                autocomplete="email" @error('email') aria-invalid="true" @enderror autofocus>
        </div>

        <div class="auth-field">
            <label for="password">Password</label>
            <div class="auth-password">
                <input type="password" id="password" name="password" placeholder="Enter password" required
                    autocomplete="current-password" @error('password') aria-invalid="true" @enderror>
                <button type="button" data-show-password="password" aria-label="Show password">Show</button>
            </div>
        </div>

        <button type="submit" class="auth-submit">Sign in</button>
    </form>
@endsection
