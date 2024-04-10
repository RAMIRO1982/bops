@props([
    'name' => $name,
    'options' => $options
])

<div x-data="{
        query: '',
        selected: null,
        frameworks: [
            @foreach($options as $option)
                {
                    id: {{ $option['id'] }},
                    name: '{!! html_entity_decode($option['name']) !!}',
                    disabled: false,
                },
            @endforeach
        ],
        get filteredFrameworks() {
            return this.query === '' ? this.frameworks : this.frameworks.filter((framework) => {
                return framework.name.toLowerCase().includes(this.query.toLowerCase())
            })
        },
}" {{ $attributes->class(['w-full']) }}>
    <div x-combobox name="{{ $name }}" x-model="selected">
        <div
            class="mt-1 relative rounded-md focus-within:ring-2 focus-within:ring-indigo-500 focus:ring-indigo-500 shadow-sm">
            <div
                class="flex items-center justify-between gap-2 bg-white pl-5 pr-3 py-2 border block mt-1 w-full rounded-md border-gray-300 focus:border-indigo-500">
                <input
                    x-combobox:input
                    :display-value="framework => framework.name"
                    @change="query = $event.target.value;"
                    class="border-none p-0 focus:outline-none focus:ring-0 w-[90%]"
                    placeholder="{{ __('Search') }}..."
                    id="{{ $name }}"
                    autofocus
                    autocomplete="off"
                />
                <button x-combobox:button class="absolute inset-y-0 right-0 flex items-center pr-2">
                    <!-- Heroicons up/down -->
                    <svg class="shrink-0 w-5 h-5 text-gray-500" viewBox="0 0 20 20" fill="none"
                         stroke="currentColor">
                        <path d="M7 7l3-3 3 3m0 6l-3 3-3-3" stroke-width="1.5" stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>

            <div x-combobox:options x-cloak
                 class="absolute left-0 max-w-xs w-full max-h-60 mt-2 z-10 origin-top-right overflow-auto bg-white border border-gray-200 rounded-md shadow-md outline-none"
                 x-transition.out.opacity>
                <ul class="divide-y divide-gray-100">
                    <template x-for="framework in filteredFrameworks" :key="framework.id" hidden>
                        <li
                            x-combobox:option
                            :value="framework"
                            :disabled="framework.disabled"
                            :class="{
                                'bg-cyan-500/10 text-gray-900': $comboboxOption.isActive,
                                'text-gray-600': ! $comboboxOption.isActive,
                                'opacity-50 cursor-not-allowed': $comboboxOption.isDisabled,
                            }"
                            class="flex items-center cursor-default justify-between gap-2 w-full px-4 py-2 text-sm"
                        >
                            <span x-text="framework.name"></span>
                            <span x-show="$comboboxOption.isSelected" class="text-cyan-600 font-bold">&check;</span>
                        </li>
                    </template>
                </ul>
                <p x-show="filteredFrameworks.length == 0" class="px-4 py-2 text-sm text-gray-600">No results.</p>
            </div>
        </div>
    </div>
</div>
@push('js')
    <script defer src="https://unpkg.com/@alpinejs/ui@3.13.3-beta.1/dist/cdn.min.js"></script>
    <script defer src="https://unpkg.com/@alpinejs/focus@3.13.3/dist/cdn.min.js"></script>
@endpush
