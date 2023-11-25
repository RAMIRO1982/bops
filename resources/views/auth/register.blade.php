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
                    <livewire:company-registration/>
                </div>
                <div class="w-1/2">
                    <x-label for="city" value="{{ __('City') }}"/>
                    <x-input id="city" class="block mt-1 w-full" type="text" name="city"
                             :value="old('city')" required autofocus autocomplete="city"/>
                </div>
            </div>
            <div class="flex mt-4"
                 @company-id-updated.window="($event.detail.value === '') ? $el.classList.remove('hidden') : $el.classList.add('hidden')"
                 x-data="segmentsDropdownAlpine"
            >
                <livewire:service-registration/>
                <div class="w-1/2">
                    <x-label for="segments" value="{{ __('Segments') }}"/>
                    <select x-ref="select" :multiple="multiple" id="segments" name="segments"
                            x-on:new-segments.window="options = updateSegments($event.detail[0])"></select>
                </div>
                @push('js')
                    <link rel="stylesheet"
                          href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css"/>
                    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
                    <script>
                        function updateSegments(segments) {
                            let options = [];
                            segments.forEach((segment) => options.push({value: segment.value, label: segment.label}));

                            return options;
                        }

                        let segmentsDropdownAlpine = {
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
            </div>
            <div class="flex mt-4">
                <div class="w-full">
                    <x-label for="asdf" value="{{ __('How can BOPS help you?') }}"/>
                    <x-input id="asdf" class="block mt-1 w-full" type="text" name="asdf"
                             :value="old('asdf')" required autofocus autocomplete="asdf"/>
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
</x-guest-layout>
