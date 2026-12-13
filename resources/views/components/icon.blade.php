@props(['name'])
<svg class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('tag') <path d="M20.5 13.5 13.5 20.5a2 2 0 0 1-2.8 0L3 12.8V4a1 1 0 0 1 1-1h8.8l7.7 7.7a2 2 0 0 1 0 2.8Z"/><circle cx="8" cy="8" r="1"/> @break
        @case('repeat') <path d="m17 2 4 4-4 4m4-4H7a4 4 0 0 0-4 4m4 12-4-4 4-4m-4 4h14a4 4 0 0 0 4-4"/> @break
        @case('clock') <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18m-12 5h.01m3 0h.01m3 0h.01m-6 3h.01m3 0h.01"/> @break
        @case('leaf') <path d="M20 4c1 10-2 15-9 15a6 6 0 0 1-6-6C5 6 14 7 20 4ZM4 22c2-6 6-9 10-11"/> @break
        @case('search') <circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4 4"/> @break
        @case('eye') <path d="M2 12s3.6-6 10-6 10 6 10 6-3.6 6-10 6-10-6-10-6Z"/><circle cx="12" cy="12" r="2.5"/> @break
        @case('eye-off') <path d="m3 3 18 18M10 6.2A11 11 0 0 1 12 6c6.4 0 10 6 10 6a16 16 0 0 1-2.8 3.1M6.2 7.8C3.5 9.6 2 12 2 12s3.6 6 10 6c1.6 0 3.1-.4 4.4-1"/> @break
        @case('chevron') <path d="m6 9 6 6 6-6"/> @break
        @case('arrow') <path d="M4 12h15m-6-6 6 6-6 6"/> @break
        @case('back') <path d="M20 12H5m6-6-6 6 6 6"/> @break
        @case('menu') <path d="M4 6h16M4 12h16M4 18h16"/> @break
        @case('plus') <path d="M12 5v14M5 12h14"/> @break
        @case('pin') <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/> @break
        @case('heart') <path d="M20.8 5.9a5 5 0 0 0-7.1 0L12 7.6l-1.7-1.7a5 5 0 0 0-7.1 7.1L12 22l8.8-9a5 5 0 0 0 0-7.1Z"/> @break
        @case('chat') <path d="M21 11.5a8.4 8.4 0 0 1-9 8.5 9 9 0 0 1-3.8-.8L3 21l1.6-4.8A8.1 8.1 0 0 1 3 11.5a9 9 0 0 1 18 0Z"/><path d="M8 12h.01m4 0h.01m4 0h.01"/> @break
        @case('camera') <path d="m8 6 1.5-2h5L16 6h3a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2Z"/><circle cx="12" cy="13" r="3.5"/> @break
        @case('book') <path d="M12 6v15m0-15C8 3 5 3 2 4v15c4-1 7-1 10 2 3-3 6-3 10-2V4c-3-1-6-1-10 2Z"/> @break
        @case('laptop') <rect x="4" y="4" width="16" height="12" rx="1"/><path d="m4 16-2 4h20l-2-4"/> @break
        @case('pencil') <path d="m14 5 5 5M4 20l5-.8L21 7l-4-4L5 15l-1 5Z"/> @break
        @case('shirt') <path d="m8 4-6 4 3 5 3-2v9h8v-9l3 2 3-5-6-4c0 4-8 4-8 0Z"/> @break
        @case('home') <path d="m3 10 9-7 9 7v10H3Zm6 10v-6h6v6"/> @break
        @case('ball') <circle cx="12" cy="12" r="9"/><path d="M4 7c7 0 12 5 13 13M7 20c0-7 5-12 13-13"/> @break
        @case('user') <circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/> @break
        @case('check') <circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/> @break
        @case('send') <path d="m3 3 18 9-18 9 3-9-3-9Zm3 9h15"/> @break
        @default <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>
    @endswitch
</svg>
