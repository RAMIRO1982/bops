<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo/>
        </x-slot>

        <x-validation-errors class="mb-4"/>

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="flex mt-4">
                <div class="w-1/2 mr-4">
                    <x-label for="name" value="{{ __('Name') }}"/>
                    <x-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required
                             autofocus autocomplete="name"/>
                </div>
                <div class="w-1/2">
                    <x-label for="email" value="{{ __('Email') }}"/>
                    <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')"
                             required
                             autocomplete="username"/>
                </div>
            </div>
            <div class="flex mt-4">
                <div class="w-1/2 mr-4">
                    <x-label for="city" value="{{ __('City') }}"/>
                    <div x-data="cityDropdown"
                         class="max-w-xs w-full">
                        <div x-combobox x-model="selected">
                            <div
                                class="mt-1 relative rounded-md focus-within:ring-2 focus-within:ring-indigo-500 focus:ring-indigo-500 shadow-sm">
                                <div
                                    class="flex items-center justify-between gap-2 bg-white pl-5 pr-3 py-2 border block mt-1 w-full rounded-md border-gray-300 focus:border-indigo-500">
                                    <input
                                        x-combobox:input
                                        :display-value="framework => framework.name"
                                        @change="query = $event.target.value;"
                                        class="border-none p-0 focus:outline-none focus:ring-0 w-[90%]"
                                        placeholder="{{ old('city') ?? "Search..."}}"
                                        name="city"
                                        id="city"
                                        required autofocus
                                        autocomplete="off"
                                    />
                                    <button x-combobox:button class="absolute inset-y-0 right-0 flex items-center pr-2">
                                        <!-- Heroicons up/down -->
                                        <svg class="shrink-0 w-5 h-5 text-gray-500" viewBox="0 0 20 20" fill="none"
                                             stroke="currentColor">
                                            <path d="M7 7l3-3 3 3m0 6l-3 3-3-3" stroke-width="1.5"
                                                  stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </button>
                                </div>

                                <div x-combobox:options x-cloak
                                     class="absolute left-0 max-w-xs w-full max-h-60 mt-2 z-10 origin-top-right overflow-auto bg-white border border-gray-200 rounded-md shadow-md outline-none"
                                     x-transition.out.opacity>
                                    <ul class="divide-y divide-gray-100">
                                        <template
                                            x-for="framework in filteredFrameworks"
                                            :key="framework.id"
                                            hidden
                                        >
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

                                                <span x-show="$comboboxOption.isSelected"
                                                      class="text-cyan-600 font-bold">&check;</span>
                                            </li>
                                        </template>
                                    </ul>

                                    <p x-show="filteredFrameworks.length == 0" class="px-4 py-2 text-sm text-gray-600">
                                        No results.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="w-1/2">
                    <livewire:company-registration/>
                </div>
            </div>
            <div class="flex mt-4"
                 @company-id-updated.window="($event.detail.value === '') ? $el.classList.remove('hidden') : $el.classList.add('hidden')"
                 x-data="segmentsDropdown"
            >
                <livewire:service-registration/>
                <div class="w-1/2">
                    <x-label for="segments" value="{{ __('Segments') }}"/>
                    <select x-ref="select" :multiple="multiple" id="segments" name="segments" class=""
                            x-on:new-segments.window="options = updateSegments($event.detail[0])"></select>
                </div>
            </div>
            <div class="flex mt-4">
                <div class="w-full">
                    <x-label for="need" value="{{ __('How can BOPS help you?') }}"/>
                    <select id="need" name="need"
                            class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1"
                            required autofocus>
                        @php $needs = \App\Models\Need::all(); @endphp
                        <option value=""></option>
                        @foreach($needs as $need)
                            <option value="{{ $need->id }}">{{ $need->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex mt-4">
                <div class="w-1/2 mr-4">
                    <x-label for="password" value="{{ __('Password') }}"/>
                    <x-input id="password" class="block mt-1 w-full" type="password" name="password" required
                             autocomplete="new-password"/>
                </div>

                <div class="w-1/2">
                    <x-label for="password_confirmation" value="{{ __('Confirm Password') }}"/>
                    <x-input id="password_confirmation" class="block mt-1 w-full" type="password"
                             name="password_confirmation" required autocomplete="new-password"/>
                </div>
            </div>

            @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                <div class="mt-4">
                    <x-label for="terms">
                        <div class="flex items-center">
                            <x-checkbox name="terms" id="terms" required/>

                            <div class="ml-2">
                                {!! __('I agree to the :terms_of_service and :privacy_policy', [
                                        'terms_of_service' => '<a target="_blank" href="'.route('terms.show').'" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">'.__('Terms of Service').'</a>',
                                        'privacy_policy' => '<a target="_blank" href="'.route('policy.show').'" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">'.__('Privacy Policy').'</a>',
                                ]) !!}
                            </div>
                        </div>
                    </x-label>
                </div>
            @endif

            <div class="flex items-center justify-end mt-4">
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                   href="{{ route('login') }}">
                    {{ __('Already registered?') }}
                </a>

                <x-button class="ml-4">
                    {{ __('Register') }}
                </x-button>
            </div>
        </form>
    </x-authentication-card>
    @push('js')
        <script>
            function updateSegments(segments) {
                let options = [];
                segments.forEach((segment) => options.push({value: segment.value, label: segment.label}));

                return options;
            }

            let cityDropdown = {
                query: '',
                selected: null,
                frameworks: [
                        @php
                            $cities = \App\Models\City::with("country")->get();
                        @endphp
                        @foreach($cities as $city)
                    {
                        id: {{ $city->id }},
                        name: "{!! html_entity_decode($city->getNameWithCountry()) !!}",
                        disabled: false,
                    },
                    @endforeach
                ],
                get filteredFrameworks() {
                    return this.query === ''
                        ? this.frameworks
                        : this.frameworks.filter((framework) => {
                            return framework.name.toLowerCase().includes(this.query.toLowerCase())
                        })
                },
            };

            let segmentsDropdown = {
                multiple: true,
                value: [],
                options: [],
                init() {
                    this.$nextTick(() => {
                        let choices = new Choices(this.$refs.select)

                        let refreshChoices = () => {
                            let selection = this.multiple ? this.value : [this.value]

                            choices.clearStore()
                            choices.setChoices(this.options.map(({value, label}) => ({
                                value,
                                label,
                                selected: selection.includes(value),
                            })))
                        }

                        refreshChoices()

                        this.$refs.select.addEventListener('change', () => {
                            this.value = choices.getValue(true)
                        })

                        this.$watch('value', () => refreshChoices())
                        this.$watch('options', () => refreshChoices())
                    })
                }
            };
        </script>
    @endpush
</x-guest-layout>
