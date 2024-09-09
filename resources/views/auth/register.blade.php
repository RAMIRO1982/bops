<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo/>
        </x-slot>

        <form method="POST" action="{{ route('register') }}" autocomplete="off">
            @csrf
            <div class="md:flex">
                <div class="w-full md:w-1/2 mb-4 md:mb-0 md:mr-4">
                    <x-label for="name" value="{{ __('Name') }}" required="true"/>
                    <x-input id="name" type="text" name="name" :value="old('name')" autofocus
                             class="w-full mt-1 block"/>
                    <div>
                        @error('name') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="w-full md:w-1/2 md:mb-0">
                    <x-label for="lastname" value="{{ __('Lastname') }}" required="true"/>
                    <x-input id="lastname" type="text" name="lastname" :value="old('lastname')" autofocus
                             class="w-full mt-1 block"/>
                    <div>
                        @error('lastname') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <div class="md:flex mt-4">
                <div class="w-full md:w-1/2 mb-4 md:mb-0 md:mr-4">
                    <x-label for="email" value="{{ __('Email') }}" required="true"
                             help="{{ __('You must enter your personal email') }}"/>
                    <x-input id="email" type="text" name="email" :value="old('email')"
                             class="w-full mt-1 block"/>
                    <div>
                        @error('email') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="w-full md:w-1/2 md:mb-0">
                    <x-label for="company" value="{{ __('Company') }}" required="true"/>
                    <x-registration.company-dropdown/>
                    <div>
                        @error('company_name') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            <div id="serviceSegmentBlock" x-data @hide-industry.window="$('#serviceSegmentBlock').slideUp(150)"
                 @choose-industry.window="$('#serviceSegmentBlock').slideDown(300)"
                @class(['mt-4', 'hidden' => !is_null(old('company_id')) && is_numeric(old('company_id')) ])>
                <livewire:industry-segments-registration :industry_id="old('industry_id')"/>
            </div>
            <div class="md:flex mt-4">
                <div class="w-full md:w-full">
                    <x-label for="user_type_buyer" value="{{ __('How can BOPS help you?') }}" required="true"/>
                    <div class="flex flex-col md:flex-row space-y-1 md:space-y-0 md:space-x-2 mt-1">
                        <div class="flex border border-gray-200 rounded p-3 w-full md:w-1/2">
                            <div class="flex items-center h-5">
                                <input id="user_type_buyer" aria-describedby="user_type_buyer_text" type="radio" value="buyer"
                                       name="user_type" @checked(old('user_type', 'buyer') === 'buyer')
                                       class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                            </div>
                            <div class="ms-2 text-sm">
                                <label for="helper-radio"
                                       class="font-medium text-gray-900 dark:text-gray-300">{{ __('I am a Buyer') }}</label>
                                <p id="helper-radio-text"
                                   class="text-xs font-normal text-gray-500 dark:text-gray-300">{{ __('I am looking for connect with B2B suppliers') }}</p>
                            </div>
                        </div>
                        <div class="flex border border-gray-200 rounded p-3 w-full md:w-1/2">
                            <div class="flex items-center h-5">
                                <input id="user_type_seller" aria-describedby="user_type_seller_text" type="radio" value="seller"
                                       name="user_type" @checked(old('user_type', 'buyer') === 'seller')
                                       class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                            </div>
                            <div class="ms-2 text-sm">
                                <label for="helper-radio"
                                       class="font-medium text-gray-900 dark:text-gray-300">{{ __('I am a Seller') }}</label>
                                <p id="helper-radio-text"
                                   class="text-xs font-normal text-gray-500 dark:text-gray-300">{{ __('I am looking for connect with B2B customers') }}</p>
                            </div>
                        </div>
                    </div>
                    <div>
                        @error('user_type') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <div class="flex mt-4">
                <div class="w-1/2 mr-4">
                    <x-label for="password" value="{{ __('Password') }}" required="true"/>
                    <x-input id="password" type="password" name="password"
                             class="w-full mt-1 block"/>
                    <div>
                        @error('password') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="w-1/2">
                    <x-label for="password_confirmation" value="{{ __('Confirm Password') }}" required="true"/>
                    <x-input id="password_confirmation" type="password" name="password_confirmation"
                             class="w-full mt-1 block"/>
                    <div>
                        @error('password_confirmation') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                <div class="my-8">
                    <x-label for="terms">
                        <div class="flex items-center">
                            <x-checkbox name="terms" id="terms" :checked="old('terms')"/>
                            <div class="ml-2">
                                {!! __('I agree to the :terms_of_service and :privacy_policy', [
                                        'terms_of_service' => '<a target="_blank" href="'.route('terms.show').'" class="underline text-sm text-[#336699] hover:text-cyan-600">'.__('Terms of Service').'</a>',
                                        'privacy_policy' => '<a target="_blank" href="'.route('policy.show').'" class="underline text-sm text-[#336699] hover:text-cyan-600">'.__('Privacy Policy').'</a>',
                                ]) !!}
                            </div>
                        </div>
                    </x-label>
                    <div>
                        @error('terms') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            @endif

            <div class="flex items-center justify-end mt-4">
                <a class="underline text-sm text-[#336699] hover:text-cyan-600 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-cyan-600"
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
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"
                integrity="sha512-bLT0Qm9VnAYZDflyKcBaQ2gg0hSYNQrJ8RilYldYQ1FxQYoCLtUjuuRuZo+fjqhx/qtq/1itJ0C2ejDxltZVFg=="
                crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/i18n/es.min.js"></script>
    @endpush
</x-guest-layout>
