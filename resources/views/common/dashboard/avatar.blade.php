{{-- Initials badge. Needs: $id, $name --}}
@php
    $parts = preg_split('/\s+/u', trim($name), -1, PREG_SPLIT_NO_EMPTY);
    $initials = mb_strtoupper(mb_substr($parts[0] ?? '?', 0, 1) . (count($parts) > 1 ? mb_substr(end($parts), 0, 1) : ''));
    $avatarColors = ['#3b6fe0', '#7a4fd6', '#0f8794', '#c04f22', '#b23f8c', '#17854a', '#546a8a'];
@endphp
<span class="sxd-avatar" style="background: {{ $avatarColors[(int) $id % count($avatarColors)] }}" aria-hidden="true">{{ $initials }}</span>
