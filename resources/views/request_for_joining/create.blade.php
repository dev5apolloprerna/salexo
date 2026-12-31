{{-- Public joining request page (no login) --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Salexo</title>
    @include('common.favicon')
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/salexo-ui.css') }}?v=3" rel="stylesheet">
</head>

<body class="sx sx-public">
    <header class="sx-public-top">
        <a href="{{ route('front.index') }}"><img src="{{ asset('assets/images/logo.png') }}" alt="Salexo home page"></a>
        <h1>Join Salexo</h1>
        <p>Tell us about your company and choose a plan. We will contact you to set up your account.</p>
    </header>

    <main class="main-content">
        @if (session('error'))
            <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
        @endif
        <div class="card">
            <div class="card-body">
                @include('request_for_joining._form')
            </div>
        </div>
    </main>
</body>

</html>
