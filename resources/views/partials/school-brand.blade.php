@php
    $schoolName = $school->school_name ?: 'CBT Sekolah';
    $logoUrl = $school->logo_url;
    $asLink = $asLink ?? true;
    $brandHref = auth()->check() ? route('dashboard') : route('login');
    $tag = $asLink ? 'a' : 'div';
@endphp
<{{ $tag }}
    @if($asLink) href="{{ $brandHref }}" @endif
    class="school-brand {{ $brandClass ?? '' }}"
    title="{{ $schoolName }}"
>
    <img src="{{ $logoUrl ?: '/icons/icon-192.png?v=3' }}" alt="{{ $schoolName }}" class="school-logo">
    <span class="school-name">{{ $schoolName }}</span>
</{{ $tag }}>
