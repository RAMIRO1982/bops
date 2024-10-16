@props([
    'elementId',
    'elementName',
    'filter',
    'class' => '',
    'fontSize' => ''
])

<flux:badge color="lime" x-data="{ show: true }" x-show="show" wire:key="{{ $elementId }}" class="mb-1.5">
    <span class="font-extralight pr-1 capitalize text-xs">{{ __($filter) }}: </span><span
        class="font-bold text-xs">{{ __($elementName) }}</span>
    <flux:badge.close
        x-on:click="show= false; $dispatch('remove-filter', { id: '{{ $elementId }}', filter: '{{ $filter }}', class: '{{ $class }}' })" />
</flux:badge>
