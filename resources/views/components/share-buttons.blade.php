<div {{ $attributes->class(['flex items-center justify-center']) }}>
    <flux:button variant="ghost" x-tooltip="{{ __('Copy link') }}" class="!text-zinc-500 !px-1" size="xs"
                 x-on:click="navigator.clipboard.writeText('{{ $shortUrl }}'); $dispatch('notify', { content: '{{ __('Link copied to clipboard.') }}', type: 'success'})"
    >
        <flux:icon.document-duplicate/>
    </flux:button>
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
