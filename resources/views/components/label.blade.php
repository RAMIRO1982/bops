@props(['value', 'required' => false , 'help' => ''])

<div class="flex">
    @if($help)
        <x-help-tooltip :help="$help"/>
    @endif
    <label {{ $attributes->merge(['class' => 'block font-medium text-xs md:text-sm text-[#336699] truncate']) }}>
        {{ $value ?? $slot }}
        @if($required)
            <span class="text-red-500 bold">*</span>
        @endif
    </label>
</div>
