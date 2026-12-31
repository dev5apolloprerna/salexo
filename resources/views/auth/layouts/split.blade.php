{{-- Shared frame for signed-out pages: brand panel on the left, form on the right.
     Sections: title, content, scripts --}}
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
    <div class="auth">
        <aside class="auth-brand">
            <p class="auth-promise">Every lead gets a call back.</p>

            {{-- The Salexo mark, with its three parts named as the steps of a sale --}}
            <svg class="auth-ring" viewBox="0 0 440 440" role="img" aria-label="A lead moves from new lead, to follow up, to deal done">
                <path class="ring-tail" d="M88 296 C84 340 74 370 44 402 C40 416 50 422 62 418 C100 406 128 396 152 386 Z" />
                <g fill="none" stroke-width="112">
                    <circle class="ring-part ring-done" cx="220" cy="210" r="144" pathLength="360" transform="rotate(34 220 210)" />
                    <circle class="ring-part ring-new" cx="220" cy="210" r="144" pathLength="360" transform="rotate(-91 220 210)" />
                    <circle class="ring-part ring-follow" cx="220" cy="210" r="144" pathLength="360" transform="rotate(-44 220 210)" />
                </g>
                <g class="ring-text">
                    <text x="272" y="72">New</text>
                    <text x="272" y="92">lead</text>
                    <text class="on-light" x="362" y="205">Follow</text>
                    <text class="on-light" x="362" y="225">up</text>
                    <text class="on-light" x="118" y="304">Deal done</text>
                </g>
            </svg>
        </aside>

        <main class="auth-main">
            <div class="auth-form">
                <a class="auth-logo" href="{{ route('front.index') }}">
                    <img src="{{ asset('assets/images/logo.png') }}" alt="Salexo home page" width="928" height="273">
                </a>
                @yield('content')
            </div>
            <footer class="auth-foot">
                <span>&copy; {{ date('Y') }} Salexo</span>
                <a href="{{ route('front.term_and_condition') }}">Terms</a>
                <a href="{{ route('privacy_policy') }}">Privacy</a>
                <a href="https://wa.me/919427534693" target="_blank" rel="noopener">Help on WhatsApp</a>
            </footer>
        </main>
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
