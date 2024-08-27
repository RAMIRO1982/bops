<div {{ $attributes->class(['flex items-center justify-center space-x-1']) }}>
    <button class="btn-copy-link p-1 rounded-lg hover:bg-blue-100"
            x-on:click="navigator.clipboard.writeText('{{ $shortUrl }}'); $dispatch('notify', { content: '{{ __('Link copied to clipboard.') }}', type: 'success'})"
            x-tooltip="{{ __('Copy link') }}">
        <x-icons.copy width="6"/>
    </button>
    <a
        class="p-1 rounded-lg hover:bg-blue-100"
        href="whatsapp://send?text={{ $message }}: {{ $shortUrl }}" target="_blank" x-tooltip="{{ __('Share on whatsapp') }}">
        <x-icons.whatsapp width="6"/>
    </a>
    <a
        class="p-1 rounded-lg hover:bg-blue-100"
        href="mailto:?subject={{ $message }}&body={{ $shortUrl }}" target="_blank"
        x-tooltip="{{ __('Share by email') }}">
        <x-icons.mail width="6"/>
    </a>
</div>
