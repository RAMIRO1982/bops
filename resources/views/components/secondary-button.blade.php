<flux:button :type="$type ?? 'button'" {{ $attributes->merge(['class' => '!text-[#336699] !border-[#336699] transition ease-in-out duration-150']) }}>
    {{ $slot }}
</flux:button>
