@props([
    'name' => $name,
    'options' => $options
])

{{--    <div x-combobox name="{{ $name }}" x-model="selected">--}}
{{--                <input--}}
{{--                    x-combobox:input--}}
{{--                    :display-value="framework => framework.name"--}}
{{--                    @change="query = $event.target.value;"--}}
{{--                    class="border-none p-0 focus:outline-none focus:ring-0 w-[90%]"--}}
{{--                    placeholder="{{ __('Search') }}..."--}}
{{--                    id="{{ $name }}"--}}
{{--                    autofocus--}}
{{--                    autocomplete="off"--}}
{{--                />--}}

<div
    x-data="{
        query: '',
        selected: null,
        options: [
            @foreach($options as $option)
                {
                    id: {{ $option['id'] }},
                    name: '{!! html_entity_decode($option['name']) !!}',
                    disabled: false,
                },
            @endforeach
        ],
        get filteredOptions() {
            return this.query === ''
                ? this.options
                : this.options.filter((option) => {
                    return option.name.toLowerCase().startsWith(this.query.toLowerCase())
                })
        },
    }"
    {{ $attributes->class(['max-w-xs w-full']) }}
>
    <div x-combobox x-model="selected" name="{{ $name }}">
        <div class="mt-1 relative rounded-md focus-within:ring-2 focus-within:ring-indigo-500">
            <div class="flex items-center justify-between gap-2 w-full bg-white pl-3 pr-3 py-2 rounded-md border border-gray-300 rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md w-full mt-1 block">
                <input
                    x-combobox:input
                    :display-value="option => option.name"
                    @change="query = $event.target.value;"
                    class="border-none p-0 focus:outline-none focus:ring-0 w-full"
                    placeholder="{{ __('- Please choose an option -') }}"
                />
                <button x-combobox:button class="absolute inset-y-0 right-0 flex items-center pr-2">
                    <!-- Heroicons up/down -->
                    <svg class="shrink-0 w-5 h-5 text-gray-500" viewBox="0 0 20 20" fill="none" stroke="currentColor"><path d="M7 7l3-3 3 3m0 6l-3 3-3-3" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" /></svg>
                </button>
            </div>

            <div x-combobox:options x-cloak class="absolute left-0 max-w-xs w-full max-h-60 mt-2 z-10 origin-top-right overflow-auto bg-white border border-gray-200 rounded-md shadow-md outline-none" x-transition.out.opacity>
                <ul class="divide-y divide-gray-100">
                    <template
                        x-for="option in filteredOptions"
                        :key="option.id"
                        hidden
                    >
                        <li
                            x-combobox:option
                            :value="option"
                            :disabled="option.disabled"
                            :class="{
                                'bg-cyan-500/10 text-gray-900': $comboboxOption.isActive,
                                'text-gray-600': ! $comboboxOption.isActive,
                                'opacity-50 cursor-not-allowed': $comboboxOption.isDisabled,
                            }"
                            class="flex items-center cursor-default justify-between gap-2 w-full px-4 py-2 text-sm"
                        >
                            <span x-text="option.name"></span>

                            <span x-show="$comboboxOption.isSelected" class="text-cyan-600 font-bold">&check;</span>
                        </li>
                    </template>
                </ul>

                <p x-show="filteredOptions.length == 0" class="px-4 py-2 text-sm text-gray-600">{{ __('No results found.') }}</p>
            </div>
        </div>
    </div>
</div>
@push('js')
    <script defer src="https://unpkg.com/@alpinejs/ui@3.13.8-beta.0/dist/cdn.min.js"></script>
    <script defer src="https://unpkg.com/@alpinejs/focus@3.13.8/dist/cdn.min.js"></script>
@endpush
