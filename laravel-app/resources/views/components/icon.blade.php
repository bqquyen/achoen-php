@props(['name'])
<svg viewBox="0 0 24 24" aria-hidden="true" {{ $attributes }}>
    @switch($name)
        @case('dashboard') <rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/> @break
        @case('users') <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2m20 0v-2a4 4 0 0 0-3-4m-3-12a4 4 0 0 1 0 8"/><circle cx="9" cy="7" r="4"/> @break
        @case('store') <path d="M3 9l2-5h14l2 5v2a2 2 0 0 1-4 0 2 2 0 0 1-5 0 2 2 0 0 1-5 0 2 2 0 0 1-4 0V9zm1 5v7h16v-7m-10 7v-5h4v5"/> @break
        @case('case') <rect x="3" y="7" width="18" height="14" rx="2"/><path d="M8 7V4h8v3M3 13h18m-11 0v2h4v-2"/> @break
        @case('clock') <circle cx="12" cy="12" r="9"/><path d="M12 7v5h4"/> @break
        @case('calendar') <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18m-13 4h2m4 0h2m-8 3h2"/> @break
        @case('check') <rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V2h6v2m-6 9 2 2 4-4"/> @break
        @case('card') <rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18m-14 5h3"/> @break
        @case('chart') <path d="M3 4v16h18M8 15v-3m5 3V8m5 7V5"/> @break
        @case('swap') <path d="M3 7h17l-4-4m4 14H3l4 4"/> @break
        @case('leave') <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18M9 13l6 5m0-5-6 5"/> @break
        @case('settings') <circle cx="12" cy="12" r="3"/><path d="M10 3h4l1 3 3-.2 2 3-1.5 2.2 1.5 3-2 3-3-.2-1 3h-4l-1-3-3 .2-2-3 1.5-3L4 8.8l2-3L9 6z"/> @break
        @case('user') <circle cx="12" cy="7" r="4"/><path d="M5 21v-2a4 4 0 0 1 4-4h6a4 4 0 0 1 4 4v2"/> @break
        @case('menu') <path d="M4 6h16M4 12h16M4 18h16"/> @break
        @case('panel') <rect x="3" y="4" width="18" height="16" rx="2"/><path d="M9 4v16m7-11-3 3 3 3"/> @break
        @case('close') <path d="m6 6 12 12M18 6 6 18"/> @break
        @case('search') <circle cx="10" cy="10" r="6"/><path d="m15 15 5 5"/> @break
        @case('moon') <path d="M20 15a8.5 8.5 0 0 1-11-11 8.5 8.5 0 1 0 11 11Z"/> @break
        @case('sun') <circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M2 12h2m16 0h2M5 5l1 1m12 12 1 1M19 5l-1 1M6 18l-1 1"/> @break
        @case('down') <path d="m6 9 6 6 6-6"/> @break
        @case('plus') <path d="M12 5v14M5 12h14"/> @break
        @case('arrow') <path d="M7 17 17 7M7 7h10v10"/> @break
    @endswitch
</svg>
