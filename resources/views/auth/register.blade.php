<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo/>
        </x-slot>

        <form method="POST" action="{{ route('register') }}" autocomplete="off">
            @csrf

            <div class="flex mt-4">
                <div class="w-1/2 mr-4">
                    <x-label for="name" value="{{ __('Name') }}" required="true" help="{{ __('You must enter your personal email') }}"/>
                    <x-input id="name" type="text" name="name" :value="old('name')" autofocus
                             class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1 block"/>
                    <div>
                        @error('name') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="w-1/2">
                    <x-label for="email" value="{{ __('Email') }}" required="true"/>
                    <x-input id="email" type="text" name="email" :value="old('email')"
                             class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1 block"/>
                    <div>
                        @error('email') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <div class="flex mt-4">
                <div class="w-1/2 mr-4">
                    <x-label for="city" value="{{ __('City') }}"/>
                    <x-simple-combo-with-autocomple :placeholder="__('- Please choose an option -')" name="city" :value="old('city')">
                        @foreach(\App\Models\City::with("country")->orderBy('name')->get() as $city)
                            <option value="{{ $city->id }}">{{ $city->getNameWithCountry() }}</option>
                        @endforeach
                    </x-simple-combo-with-autocomple>
                    <div>
                        @error('city') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="w-1/2">
                    <x-label for="company" value="{{ __('Company') }}" required="true"/>
                    <livewire:company-registration :company_id="old('company_id')" :company_name="old('company_name')"/>
                    <div>
                        @error('company_name') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <livewire:industry-segments-registration :industry_id="old('industry_id')"/>

            <div class="flex mt-4">
                <div class="w-1/2">
                    <x-label for="needs" value="{{ __('How can BOPS help you?') }}" required="true"/>
                    <x-combo id="needs" name="needs" class="w-full">
                        <option value="">{{ __('- Please choose an option -') }}</option>
                        @foreach(\App\Models\Need::orderBy('description')->get() as $need)
                            <option value="{{ $need->id }}" {{ !is_null(old('needs')) && old('needs') == $need->id ? 'selected' : '' }}>
                                {{ $need->description }}
                            </option>
                        @endforeach
                    </x-combo>
                    <div>
                        @error('needs') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <div class="flex mt-4">
                <div class="w-1/2 mr-4">
                    <x-label for="password" value="{{ __('Password') }}" required="true"/>
                    <x-input id="password" type="password" name="password"
                             class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1 block"/>
                    <div>
                        @error('password') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="w-1/2">
                    <x-label for="password_confirmation" value="{{ __('Confirm Password') }}" required="true"/>
                    <x-input id="password_confirmation" type="password" name="password_confirmation"
                             class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1 block"/>
                    <div>
                        @error('password_confirmation') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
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
