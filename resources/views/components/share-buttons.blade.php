<div {{ $attributes->class(['flex items-center justify-center']) }}>
    <flux:button icon="document-duplicate" variant="ghost" icon-variant="outline" x-tooltip="{{ __('Copy link') }}"
                 x-on:click="navigator.clipboard.writeText('{{ $shortUrl }}'); $dispatch('notify', { content: '{{ __('Link copied to clipboard.') }}', type: 'success'})"
                class="!text-zinc-500" size="xs"
    ></flux:button>
    <flux:button variant="ghost" icon-variant="outline" x-tooltip="{{ __('Share on whatsapp') }}" size="xs"
                 x-on:click="window.open('whatsapp://send?text={{ $message }}: {{ $shortUrl}}', '_blank')"
                class="!text-zinc-500"
    >
        <x-icons.whatsapp class="!size-5" />
    </flux:button>
    <a
        class="py-1 px-0.5 rounded hover:bg-gray-100 text-zinc-500"
        href="mailto:?subject={{ $message }}&body={{ $shortUrl }}" target="_blank"
        x-tooltip="{{ __('Share by email') }}">
        <flux:icon.envelope class="!size-5" />
    </a>
</div>
