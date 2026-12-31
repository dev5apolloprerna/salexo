{{-- Result of the last form submit --}}
@if (session('success'))
    <div class="auth-note is-good" role="status">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="auth-note" role="alert">{{ session('error') }}</div>
@endif
@if ($errors->any())
    <div class="auth-note" role="alert">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif
