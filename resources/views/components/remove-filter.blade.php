@props([
    'elementId',
    'elementName',
    'filter',
    'class' => '',
    'fontSize' => ''
])

<button type="button" x-data="{ show: true }" x-show="show" wire:key="{{ $elementId }}"
    {{ $attributes->class(['border border-gray-600  rounded-lg text-xs md:text-sm p-1 text-center inline-flex items-center mt-2 md:mt-0 mb-2 bg-gray-300 mr-2']) }}
    class=""
    >
    <span class="font-extralight pr-1">{{ __($filter) }}: </span><span
        class="font-bold {{$fontSize}}">{{ __($elementName) }}</span>
    <svg xmlns="http://www.w3.org/2000/svg" x-data="{fill: '#000000'}" :fill="fill"
         @mouseenter="fill = 'red'" @mouseleave="fill = '#000000'"
         @click="show= false; $dispatch('remove-filter', { id: '{{ $elementId }}', filter: '{{ $filter }}', class: '{{ $class }}' })"
         viewBox="-1.7 0 20.4 20.4" class="cf-icon-svg h-5 w-5 ml-1 focus:bg-red-600"
        x-tooltip="{{ __('Remove filter') }}"
    >
        <path
            d="M16.417 10.283A7.917 7.917 0 1 1 8.5 2.366a7.916 7.916 0 0 1 7.917 7.917zm-6.804.01 3.032-3.033a.792.792 0 0 0-1.12-1.12L8.494 9.173 5.46 6.14a.792.792 0 0 0-1.12 1.12l3.034 3.033-3.033 3.033a.792.792 0 0 0 1.12 1.119l3.032-3.033 3.033 3.033a.792.792 0 0 0 1.12-1.12z"/>
    </svg>
</button>
