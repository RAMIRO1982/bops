@php
    $shortURLObject = app(\AshAllenDesign\ShortURL\Classes\Builder::class)
        ->destinationUrl($link)
        ->make();
@endphp

<div {{ $attributes->class(['flex items-center justify-center space-x-2 md:space-x-3']) }}>
    <button class="btn-copy-link"
            x-on:click="navigator.clipboard.writeText('{{ $shortURLObject->default_short_url }}'); $dispatch('notify', { content: '{{ __('Link copied to clipboard.') }}', type: 'success'})"
            x-tooltip="{{ __('Copy link') }}">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-8" viewBox="0 0 24 24" fill="none">
            <path fill-rule="evenodd" clip-rule="evenodd"
                  d="M19.5 16.5L19.5 4.5L18.75 3.75H9L8.25 4.5L8.25 7.5L5.25 7.5L4.5 8.25V20.25L5.25 21H15L15.75 20.25V17.25H18.75L19.5 16.5ZM15.75 15.75L15.75 8.25L15 7.5L9.75 7.5V5.25L18 5.25V15.75H15.75ZM6 9L14.25 9L14.25 19.5L6 19.5L6 9Z"
                  fill="#080341"/>
        </svg>
    </button>
    <a
        href="whatsapp://send?text={{ $message }}: {{ $shortURLObject->default_short_url }}" target="_blank" x-tooltip="{{ __('Share on whatsapp') }}">
        <svg viewBox="0 0 16 16" aria-hidden="true"
             class="w-6 flex-none">
            <path
                    d="M11.42 9.49c-.19-.09-1.1-.54-1.27-.61s-.29-.09-.42.1-.48.6-.59.73-.21.14-.4 0a5.13 5.13 0 0 1-1.49-.92 5.25 5.25 0 0 1-1-1.29c-.11-.18 0-.28.08-.38s.18-.21.28-.32a1.39 1.39 0 0 0 .18-.31.38.38 0 0 0 0-.33c0-.09-.42-1-.58-1.37s-.3-.32-.41-.32h-.4a.72.72 0 0 0-.5.23 2.1 2.1 0 0 0-.65 1.55A3.59 3.59 0 0 0 5 8.2 8.32 8.32 0 0 0 8.19 11c.44.19.78.3 1.05.39a2.53 2.53 0 0 0 1.17.07 1.93 1.93 0 0 0 1.26-.88 1.67 1.67 0 0 0 .11-.88c-.05-.07-.17-.12-.36-.21z"/>
            <path
                    d="M13.29 2.68A7.36 7.36 0 0 0 8 .5a7.44 7.44 0 0 0-6.41 11.15l-1 3.85 3.94-1a7.4 7.4 0 0 0 3.55.9H8a7.44 7.44 0 0 0 5.29-12.72zM8 14.12a6.12 6.12 0 0 1-3.15-.87l-.22-.13-2.34.61.62-2.28-.14-.23a6.18 6.18 0 0 1 9.6-7.65 6.12 6.12 0 0 1 1.81 4.37A6.19 6.19 0 0 1 8 14.12z"/>
        </svg>
    </a>
    <a
        href="mailto:?subject={{ $message }}&body={{ $shortURLObject->default_short_url }}" target="_blank" x-tooltip="{{ __('Share by email') }}">
        <svg xmlns="http://www.w3.org/2000/svg" fill="#000000" class="w-6 flex-none" viewBox="0 0 32 32">
            <title/>
            <g id="mail">
                <path d="M29,6H3L2.92,6a.78.78,0,0,0-.21,0l-.17.07a.65.65,0,0,0-.15.1.67.67,0,0,0-.15.14l-.06.06a.36.36,0,0,0,0,.09,1.08,1.08,0,0,0-.08.19A1.29,1.29,0,0,0,2,6.9S2,7,2,7V25a1,1,0,0,0,1,1H29a1,1,0,0,0,1-1V7A1,1,0,0,0,29,6ZM16,14.81,6.2,8H27.09ZM4,24V8.91l11.43,7.91,0,0a1.51,1.51,0,0,0,.18.09l.08,0A1.09,1.09,0,0,0,16,17h0a1,1,0,0,0,.41-.1l.07,0,0,0L28,9.79V24Z"/>
            </g>
        </svg>
    </a>
</div>
