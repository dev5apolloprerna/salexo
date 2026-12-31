{{-- Login design 2: form on the right, a look inside the app on the left.
     Design 1 is auth.layouts.split. A page changes design by changing the name in its @extends line.
     Sections: title, content, preview, scripts. Set $audience to 'admin' for the darker admin look. --}}
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Salexo</title>
    @include('common.favicon')
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/css/salexo-auth.css') }}?v=3" rel="stylesheet">
</head>

<body>
    <div class="desk {{ ($audience ?? '') === 'admin' ? 'is-admin' : '' }}">
        <main class="desk-main">
            <a class="desk-logo" href="{{ route('front.index') }}">
                <img src="{{ asset('assets/images/logo.png') }}" alt="Salexo home page" width="928" height="273">
            </a>
            <div class="desk-sheet">
                <div class="auth-form">
                    @yield('content')
                </div>
                <footer class="auth-foot">
                    <span>&copy; {{ date('Y') }} Salexo</span>
                    <a href="{{ route('front.term_and_condition') }}">Terms</a>
                    <a href="{{ route('privacy_policy') }}">Privacy</a>
                    <a href="https://wa.me/919427534693" target="_blank" rel="noopener">Help on WhatsApp</a>
                </footer>
            </div>
        </main>

        <aside class="desk-side">
            <svg class="desk-line" viewBox="0 0 700 260" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0 260 C120 245 150 150 260 160 S400 190 470 105 S610 60 700 15 V260 H0Z" fill="#5fa0e8" opacity=".12"/>
                <path d="M0 260 C120 245 150 150 260 160 S400 190 470 105 S610 60 700 15" fill="none" stroke="#8fc2f5" stroke-width="2.5" vector-effect="non-scaling-stroke" opacity=".5"/>
            </svg>
            @hasSection('preview')
                @yield('preview')
            @else
                @include('auth.includes.preview_followups')
            @endif
        </aside>
    </div>

    <script>
        document.querySelectorAll('[data-show-password]').forEach(function (button) {
            button.addEventListener('click', function () {
                var input = document.getElementById(button.dataset.showPassword);
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                button.textContent = show ? 'Hide' : 'Show';
                button.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            });
        });
    </script>
    @yield('scripts')
</body>

</html>
