@extends('auth.layouts.desk')
@section('title', 'Sign in')

@section('content')
    <h1>Sign in</h1>
    <p class="auth-lead">For companies and their employees. Use your registered mobile number.</p>

    @include('auth.includes.messages')

    <form id="loginForm" method="POST" action="{{ route('userLogin') }}">
        @csrf

        <div class="auth-field">
            <label for="mobile">Mobile number</label>
            <input type="tel" id="mobile" name="mobile" value="{{ old('mobile') }}" inputmode="numeric" pattern="[0-9]{10}"
                title="10 digit mobile number" minlength="10" maxlength="10"
                oninput="this.value = this.value.replace(/[^0-9]/g, '');" placeholder="10 digit number" required
                autocomplete="username" @error('mobile') aria-invalid="true" @enderror autofocus>
        </div>

        <div class="auth-field">
            <div class="auth-label-row">
                <label for="password">Password</label>
                <a href="{{ route('password_forgot') }}">Forgot password?</a>
            </div>
            <div class="auth-password">
                <input type="password" id="password" name="password" minlength="6" placeholder="Enter password" required
                    autocomplete="current-password" @error('password') aria-invalid="true" @enderror>
                <button type="button" data-show-password="password" aria-label="Show password">Show</button>
            </div>
        </div>

        <div class="auth-field">
            <label for="captcha">Type the characters you see</label>
            <div class="auth-captcha">
                <span id="captcha-img">{!! captcha_img() !!}</span>
                <button type="button" id="reload-captcha" aria-label="Show different characters" title="Show different characters">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true"><path d="M20 11a8 8 0 1 0-2.3 6.3M20 5v6h-6" /></svg>
                </button>
                <input type="text" id="captcha" name="captcha" minlength="4" maxlength="4" required autocomplete="off"
                    @error('captcha') aria-invalid="true" @enderror>
            </div>
        </div>

        <button type="submit" class="auth-submit">Sign in</button>
    </form>
@endsection

@section('scripts')
    <script>
        document.getElementById('reload-captcha').addEventListener('click', function () {
            fetch('{{ route('reload.captcha') }}')
                .then(function (response) { return response.json(); })
                .then(function (data) {
                    document.getElementById('captcha-img').innerHTML = data.captcha;
                    document.getElementById('captcha').value = '';
                    document.getElementById('captcha').focus();
                });
        });
    </script>
@endsection
