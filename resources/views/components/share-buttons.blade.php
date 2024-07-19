<div {{ $attributes->class(['flex items-center justify-center space-x-2 md:space-x-3']) }}>
    <button class="btn-copy-link"
            x-on:click="navigator.clipboard.writeText('{{ $shortUrl }}'); $dispatch('notify', { content: '{{ __('Link copied to clipboard.') }}', type: 'success'})"
            x-tooltip="{{ __('Copy link') }}">
        <x-icons.copy width="6"/>
    </button>
    <a
        href="whatsapp://send?text={{ $message }}: {{ $shortUrl }}" target="_blank" x-tooltip="{{ __('Share on whatsapp') }}">
        <x-icons.whatsapp width="6"/>
    </a>
    <a
        href="mailto:?subject={{ $message }}&body={{ $shortUrl }}" target="_blank"
        x-tooltip="{{ __('Share by email') }}">
        <x-icons.mail width="6"/>
    </a>
</div>
