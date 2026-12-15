@props(['name'])
<svg {{ $attributes->merge(['class' => 'icon']) }} aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
    @switch($name)
        @case('arrow') <path d="M4 12h15m-6-6 6 6-6 6"/> @break
        @case('pin') <path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0Z"/><circle cx="12" cy="10" r="2.5"/> @break
        @case('menu') <path d="M3 7h18M3 12h18M3 17h18"/> @break
        @case('close') <path d="m6 6 12 12M18 6 6 18"/> @break
        @case('instagram') <rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".8" fill="currentColor" stroke="none"/> @break
        @case('chat') <path d="M21 11.6a9 9 0 0 1-13 8L3 21l1.3-4.6A9 9 0 1 1 21 11.6Z"/><path d="M8 8c0 4 4 8 8 8l.9-2-3-1-.8 1a10 10 0 0 1-3-3l1-1L10 7Z" stroke-width="1.2"/> @break
        @case('clock') <circle cx="12" cy="12" r="9"/><path d="M12 6v6l4 2"/> @break
        @case('expand') <path d="M14 4h6v6m-6 0 6-6M10 20H4v-6m6 0-6 6"/> @break
        @case('spark') <path d="M12 1c1.2 7.1 3.2 9.1 11 11-7.8 1-9.8 3-11 11C10.5 15.5 8.5 13.5 1 12c7.5-1 9.5-3 11-11Z" fill="currentColor" stroke="none"/> @break
    @endswitch
</svg>
