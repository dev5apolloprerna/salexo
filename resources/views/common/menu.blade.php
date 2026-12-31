{{-- Left menu used by the company, employee and admin layouts.
     Needs: $menu (group title => links) and $homeUrl. A link is [label, route, routes that mark it as current, icon],
     or ['label', 'id', 'icon', 'items' => links] for a sub menu. --}}
<nav class="app-menu navbar-menu sx-menu" id="sx-menu" aria-label="Main menu">
    <a href="{{ $homeUrl }}" class="sx-menu-logo">
        <img src="{{ asset('assets/images/logo.png') }}" alt="Salexo" width="928" height="273">
    </a>

    <div class="sx-menu-scroll" id="scrollbar">
        <ul id="navbar-nav">
            @foreach ($menu as $group => $links)
                <li class="sx-menu-group">{{ $group }}</li>
                @foreach ($links as $link)
                    @if (isset($link['items']))
                        @php $open = collect($link['items'])->contains(fn ($item) => request()->routeIs($item[2])); @endphp
                        <li>
                            <a class="sx-link {{ $open ? 'is-open' : 'collapsed' }}" href="#{{ $link['id'] }}" data-bs-toggle="collapse"
                                role="button" aria-expanded="{{ $open ? 'true' : 'false' }}" aria-controls="{{ $link['id'] }}">
                                <i class="fa-solid {{ $link['icon'] }}" aria-hidden="true"></i>
                                <span>{{ $link['label'] }}</span>
                                <i class="fa-solid fa-chevron-right sx-caret" aria-hidden="true"></i>
                            </a>
                            <div class="collapse {{ $open ? 'show' : '' }}" id="{{ $link['id'] }}">
                                <ul class="sx-sub">
                                    @foreach ($link['items'] as [$label, $route, $activeOn])
                                        <li>
                                            <a href="{{ route($route) }}" @if (request()->routeIs($activeOn)) class="is-current" aria-current="page" @endif>{{ $label }}</a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </li>
                    @else
                        @php [$label, $route, $activeOn, $icon] = $link; @endphp
                        <li>
                            <a class="sx-link @if (request()->routeIs($activeOn)) is-current @endif" href="{{ route($route) }}"
                                @if (request()->routeIs($activeOn)) aria-current="page" @endif>
                                <i class="fa-solid {{ $icon }}" aria-hidden="true"></i>
                                <span>{{ $label }}</span>
                            </a>
                        </li>
                    @endif
                @endforeach
            @endforeach
        </ul>
    </div>
</nav>
<div class="sx-menu-backdrop"></div>
