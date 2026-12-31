@extends('auth.layouts.desk')
@section('title', 'Reset password')

@section('content')
    <h1>Set a new password</h1>
    <p class="auth-lead">You will use it the next time you sign in.</p>

    @include('auth.includes.messages')

    <form method="POST" action="{{ route('set_new_password_submit') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <input type="hidden" name="mobile" value="{{ $mobile }}">

        <div class="auth-field">
            <label for="password">New password</label>
            <div class="auth-password">
                <input type="password" id="password" name="password" required autocomplete="new-password"
                    @error('password') aria-invalid="true" @enderror>
                <button type="button" data-show-password="password" aria-label="Show password">Show</button>
            </div>
        </div>

        <div class="auth-field">
            <label for="password_confirmation">Type it again</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
        </div>

        <button type="submit" class="auth-submit">Save new password</button>
    </form>
@endsection
