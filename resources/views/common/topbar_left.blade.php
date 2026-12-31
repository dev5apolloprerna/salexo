{{-- Menu button, small logo and date --}}
<div class="sx-topbar-left">
    <button type="button" class="sx-menu-toggle" id="sx-menu-toggle" aria-controls="sx-menu"
        aria-expanded="true" aria-label="Show or hide menu">
        <i class="fa-solid fa-bars" aria-hidden="true"></i>
    </button>
    <span class="sx-topbar-logo"><img src="{{ asset('assets/images/logo.png') }}" alt="Salexo"></span>
    <span class="sx-today">{{ now()->format('l, j F Y') }}</span>
</div>
