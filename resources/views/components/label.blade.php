@props(['value', 'required' => false , 'help' => ''])

<div class="flex">
    @if($help)
        <x-help-tooltip :help="$help"/>
    @endif
    <label {{ $attributes->merge(['class' => 'block font-medium text-sm text-gray-700']) }}>
        {{ $value ?? $slot }}
        @if($required)
            <span class="text-red-500 bold">*</span>
        @endif
    </label>
</div>
