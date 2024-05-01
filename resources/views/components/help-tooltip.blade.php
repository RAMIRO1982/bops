@props([
    /** @var \mixed */
    'help'
])

<svg viewBox="0 0 24 24" fill="none" {{ $attributes->class(['w-4 h-4 md:w-5 md:h-5 mr-1']) }} x-data="{}" x-tooltip="{{ $help }}">
    <circle cx="12" cy="12" r="9" stroke="#292929" stroke-linecap="round" stroke-linejoin="round"
            stroke-width="2"/>
    <rect height="0.01" stroke="#292929" stroke-linejoin="round" stroke-width="3" width="0.01" x="12" y="16"/>
    <path
            d="M10.5858 7.58572C10.9754 7.1961 11.4858 7.00083 11.9965 6.99994C12.5095 6.99904 13.0228 7.1943 13.4142 7.58572C13.8047 7.97625 14 8.48809 14 8.99994C14 9.51178 13.8047 10.0236 13.4142 10.4141C13.0228 10.8056 12.5095 11.0008 11.9965 10.9999L12 11.9999"
            stroke="#292929" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
</svg>

