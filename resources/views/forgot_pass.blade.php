@extends('auth.layouts.desk')
@section('title', 'Forgot password')

@section('content')
    <h1>Forgot password</h1>
    <p class="auth-lead">Enter your mobile number. We will send a reset link to it on WhatsApp.</p>

    @include('auth.includes.messages')

    <form method="POST" action="{{ route('password_forgot_submit') }}">
        @csrf

        <div class="auth-field">
            <label for="mobile">Mobile number</label>
            <input type="tel" id="mobile" name="mobile" value="{{ old('mobile') }}" inputmode="numeric" pattern="[0-9]{10}"
                title="10 digit mobile number" maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                placeholder="10 digit number" required autocomplete="username" @error('mobile') aria-invalid="true" @enderror autofocus>
        </div>

        <button type="submit" class="auth-submit">Send reset link on WhatsApp</button>
    </form>

    <p class="auth-after"><a href="{{ route('user_login') }}">Back to sign in</a></p>
@endsection
