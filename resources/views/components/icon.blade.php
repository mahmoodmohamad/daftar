@props(['name' => 'dot'])

<svg {{ $attributes->merge(['class' => 'h-5 w-5', 'fill' => 'none', 'stroke' => 'currentColor', 'stroke-width' => '1.7', 'viewBox' => '0 0 24 24', 'stroke-linecap' => 'round', 'stroke-linejoin' => 'round', 'aria-hidden' => 'true']) }}>
    @switch($name)
        @case('home')
            <path d="M3 10.6 12 3.5l9 7.1" /><path d="M5.5 9.5V20.5h13V9.5" />
            @break
        @case('wallet')
            <path d="M3 8.5A2.5 2.5 0 0 1 5.5 6h11A2.5 2.5 0 0 1 19 8.5" />
            <path d="M3 8.5V17a3 3 0 0 0 3 3h12a2 2 0 0 0 2-2v-1" />
            <path d="M20 9.5h-4a2.5 2.5 0 0 0 0 5h4z" />
            @break
        @case('basket')
            <path d="M4 9h16l-1.5 10a2 2 0 0 1-2 1.7H7.5a2 2 0 0 1-2-1.7z" />
            <path d="M8.5 9 12 3.5 15.5 9" />
            @break
        @case('note')
            <path d="M6 3.5h9l4 4V20a1.5 1.5 0 0 1-1.5 1.5h-11A1.5 1.5 0 0 1 5 20V5A1.5 1.5 0 0 1 6.5 3.5z" />
            <path d="M9 12h6M9 16h4" />
            @break
        @case('bell')
            <path d="M18 15.5V11a6 6 0 1 0-12 0v4.5L4.5 18h15z" />
            <path d="M10 21h4" />
            @break
        @case('book')
            <path d="M4 5.5A2 2 0 0 1 6 3.5h13v15H6a2 2 0 0 0-2 2z" /><path d="M4 20.5V5.5" />
            @break
        @case('video')
            <rect x="3" y="6" width="12.5" height="12" rx="2.5" />
            <path d="M15.5 11.5 21 8.5v7l-5.5-3z" />
            @break
        @case('briefcase')
            <rect x="3" y="7.5" width="18" height="12.5" rx="2" /><path d="M9 7.5V6a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v1.5" />
            <path d="M3 12.5h18" />
            @break
        @case('fire')
            <path d="M12 3.5c3 3.5 5.5 5.6 5.5 9.2A5.5 5.5 0 0 1 12 20.5a5.5 5.5 0 0 1-5.5-7.8C7.4 10.4 9 9.2 9.6 6.6c.9 1.5 2.4 2 2.4 2z" />
            @break
        @case('card')
            <rect x="2.5" y="5.5" width="19" height="13" rx="2.5" /><path d="M2.5 10h19" />
            @break
        @case('chart')
            <path d="M4 20V4" /><path d="M4 20h16" /><path d="M8 16v-4M12.5 16V8M17 16v-6" />
            @break
        @case('tag')
            <path d="M4 11.5V4.5h7L20 13.5 13 20.5z" /><circle cx="8" cy="8" r="1.2" />
            @break
        @case('plus')
            <path d="M12 5v14M5 12h14" />
            @break
        @case('search')
            <circle cx="11" cy="11" r="6.5" /><path d="m16 16 4 4" />
            @break
        @case('check')
            <path d="m5 12.5 4.5 4.5L19 7" />
            @break
        @case('trash')
            <path d="M4 7h16" /><path d="M9 7V5h6v2" /><path d="M6 7l1 13h10l1-13" />
            @break
        @case('pencil')
            <path d="M4 20h4l10-10-4-4L4 16z" /><path d="m14.5 5.5 4 4" />
            @break
        @case('arrow-left')
            <path d="M20 12H4" /><path d="m10 6-6 6 6 6" />
            @break
        @case('grid')
            <rect x="3.5" y="3.5" width="7" height="7" rx="1.5" /><rect x="13.5" y="3.5" width="7" height="7" rx="1.5" />
            <rect x="3.5" y="13.5" width="7" height="7" rx="1.5" /><rect x="13.5" y="13.5" width="7" height="7" rx="1.5" />
            @break
        @default
            <circle cx="12" cy="12" r="7" />
    @endswitch
</svg>
