@props(['name'])
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" {{ $attributes->merge(['class' => 'size-5']) }}>
    @switch($name)
        @case('plane') <path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/> @break
        @case('swap') <path d="M7 4 3 8l4 4M3 8h18M17 20l4-4-4-4M21 16H3"/> @break
        @case('calendar') <rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/> @break
        @case('user') <circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/> @break
        @case('search') <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/> @break
        @case('arrow-right') <path d="M5 12h14M13 6l6 6-6 6"/> @break
        @case('arrow-left') <path d="M19 12H5M11 6l-6 6 6 6"/> @break
        @case('chevron-down') <path d="m6 9 6 6 6-6"/> @break
        @case('chevron-right') <path d="m9 6 6 6-6 6"/> @break
        @case('filter') <path d="M22 3H2l8 9.46V19l4 2v-8.54z"/> @break
    @endswitch
</svg>
