@php
    $since = (int) config('safezone.copyright_since', 2026);
    $now = (int) date('Y');
    $years = $since >= $now ? (string) $now : $since.'–'.$now;
@endphp
<span {{ $attributes }}>&copy; {{ $years }} {{ config('safezone.copyright_holder', 'SafeZone') }}. All rights reserved.</span>
