{{-- Picture of the company list for the admin login. The names are samples. --}}
<p class="desk-title">Keep every company account running.</p>
<p class="desk-text">Companies, plans, subscriptions and templates in one place.</p>
<div class="desk-shot" aria-hidden="true">
    <div class="desk-card">
        <div class="desk-card-head"><strong>Company subscriptions</strong><span>By end date</span></div>
        @foreach ([
            ['OD', '#c04f22', 'Orbit Dental Care', 'Monthly plan', '5 days left', '#c4445a'],
            ['VT', '#0f8794', 'Vardhman Tools', 'Six month plan', '18 days left', '#e0a100'],
            ['MF', '#3b6fe0', 'Metro Furnishing', 'Yearly plan', '7 months left', '#26824c'],
            ['KA', '#7a4fd6', 'Kaveri Agro', 'Yearly plan', '11 months left', '#26824c'],
        ] as [$initials, $tone, $name, $plan, $left, $color])
            <div class="desk-row">
                <span class="desk-face" style="background: {{ $tone }}">{{ $initials }}</span>
                <span class="desk-who"><b>{{ $name }}</b><small>{{ $plan }}</small></span>
                <span class="desk-stage" style="--stage: {{ $color }}">{{ $left }}</span>
            </div>
        @endforeach
    </div>
</div>
