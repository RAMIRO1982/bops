<flux:button :$type variant="outline" {{ $attributes->merge(['class' => '!bg-white !text-[#336699] !border-[#336699] hover:!bg-blue-100 active:!bg-blue-100 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</flux:button>
