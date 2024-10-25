<div {{ $attributes->class(['flex items-center justify-center']) }}>
    <flux:button icon="document-duplicate" variant="ghost" icon-variant="outline" x-tooltip="{{ __('Copy link') }}"
                 x-on:click="navigator.clipboard.writeText('{{ $shortUrl }}'); $dispatch('notify', { content: '{{ __('Link copied to clipboard.') }}', type: 'success'})"
                class="!text-[#336699]" size="sm"
    ></flux:button>
    <flux:button variant="ghost" icon-variant="outline" x-tooltip="{{ __('Share on whatsapp') }}" size="sm"
                 x-on:click="window.open('whatsapp://send?text={{ $message }}: {{ $shortUrl}}', '_blank')"
                class="!text-[#336699]"
    >
    <x-icons.whatsapp width="6"/>
    </flux:button>
    <a
        class="p-1 rounded hover:bg-gray-100 text-[#336699]"
        href="mailto:?subject={{ $message }}&body={{ $shortUrl }}" target="_blank"
        x-tooltip="{{ __('Share by email') }}">
        <x-icons.mail width="6"/>
    </a>
</div>
