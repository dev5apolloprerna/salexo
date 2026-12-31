{{-- Picture of the follow-up list. The names are samples. --}}
<p class="desk-title">Know who to call next.</p>
<p class="desk-text">Leads, follow-ups, tasks and quotations for your whole team.</p>
<div class="desk-shot" aria-hidden="true">
    <div class="desk-card">
        <div class="desk-card-head"><strong>Today's follow-ups</strong><span>4 calls</span></div>
        @foreach ([
            ['SP', '#3b6fe0', 'Shree Packaging', 'CRM Setup', '10:30 AM', 'Demo', '#7a5bd0'],
            ['BK', '#0f8794', 'Blue Kite Exports', 'Website Design', '11:45 AM', 'New lead', '#3c74cb'],
            ['NT', '#c04f22', 'Nirmal Textiles', 'Mobile App', '3:00 PM', 'Quotation sent', '#157f8a'],
            ['GF', '#7a4fd6', 'Greenleaf Foods', 'Annual Support', '4:15 PM', 'Negotiation', '#e07a2f'],
        ] as [$initials, $tone, $name, $service, $time, $stage, $color])
            <div class="desk-row">
                <span class="desk-face" style="background: {{ $tone }}">{{ $initials }}</span>
                <span class="desk-who"><b>{{ $name }}</b><small>{{ $service }}</small></span>
                <span class="desk-when">{{ $time }}</span>
                <span class="desk-stage" style="--stage: {{ $color }}">{{ $stage }}</span>
            </div>
        @endforeach
    </div>
    <div class="desk-toast">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
        <span><b>Deal done</b><small>Sunrise Academy</small></span>
    </div>
</div>
