@props([
    'class' => 'h-20 w-20',
])

@php($uid = \Illuminate\Support\Str::uuid()->toString())

<svg {{ $attributes->merge(['class' => $class.' safi-logo-svg']) }} viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <defs>
        <linearGradient id="safi-brand-{{ $uid }}" x1="18" y1="8" x2="102" y2="112" gradientUnits="userSpaceOnUse">
            <stop stop-color="#1d4ed8"/>
            <stop offset="0.5" stop-color="#0ea5e9"/>
            <stop offset="1" stop-color="#22d3ee"/>
        </linearGradient>
        <linearGradient id="safi-air-{{ $uid }}" x1="60" y1="0" x2="110" y2="70" gradientUnits="userSpaceOnUse">
            <stop stop-color="#38bdf8" stop-opacity="0"/>
            <stop offset="0.35" stop-color="#22d3ee" stop-opacity="0.55"/>
            <stop offset="1" stop-color="#a5f3fc" stop-opacity="0.95"/>
        </linearGradient>
    </defs>
    <rect x="8" y="8" width="104" height="104" rx="28" fill="url(#safi-brand-{{ $uid }})" fill-opacity="0.14"/>
    <path d="M28 78h44v22H28V78Z" fill="url(#safi-brand-{{ $uid }})" fill-opacity="0.38"/>
    <path d="M36 52h36v26H36V52Z" fill="url(#safi-brand-{{ $uid }})"/>
    <path d="M44 36h20v16H44V36Z" fill="url(#safi-brand-{{ $uid }})" fill-opacity="0.88"/>
    <path d="M52 22h4v10h-4V22Z" fill="url(#safi-brand-{{ $uid }})"/>
    <path d="M70 28c18 4 28 18 30 36" stroke="url(#safi-air-{{ $uid }})" stroke-width="5" stroke-linecap="round"/>
    <path d="M74 40c12 2 20 12 22 26" stroke="url(#safi-air-{{ $uid }})" stroke-width="3.5" stroke-linecap="round" opacity="0.85"/>
    <path d="M78 50c8 1 14 8 15 18" stroke="url(#safi-air-{{ $uid }})" stroke-width="2.5" stroke-linecap="round" opacity="0.72"/>
    <circle cx="92" cy="24" r="4" fill="#22d3ee" opacity="0.95"/>
    <circle cx="100" cy="38" r="2.5" fill="#67e8f9" opacity="0.88"/>
</svg>
