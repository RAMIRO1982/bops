<flux:button :type="$type ?? 'submit'" variant="outline" {{ $attributes->merge(['class' => '!bg-[#336699] !text-white hover:!bg-cyan-600 active:!bg-cyan-600 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</flux:button>
