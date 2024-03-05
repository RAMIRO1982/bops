<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo/>
        </x-slot>

        <x-validation-errors class="mb-4"/>

        <form method="POST" action="{{ route('register') }}" autocomplete="off">
            @csrf
            <div class="flex mt-4">
                <div class="w-1/2 mr-4">
                    <x-label for="name" value="{{ __('Name') }}" required="true"/>
                    <x-input id="name" type="text" name="name" :value="old('name')" autofocus
                        @class([
                           'border-red-500 rounded-md shadow-sm w-full mt-1' => $errors->has('name'),
                           'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1 block' => !$errors->has('name'),
                        ]) />
                    <div>
                        @error('name') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="w-1/2">
                    <x-label for="email" value="{{ __('Email') }}" required="true"/>
                    <x-input id="email" type="email" name="email" :value="old('email')"
                        @class([
                           'border-red-500 rounded-md shadow-sm w-full mt-1' => $errors->has('email'),
                           'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1 block' => !$errors->has('email'),
                        ]) />
                    <div>
                        @error('email') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            <div class="flex mt-4">
                <div class="w-1/2 mr-4">
                    <x-label for="city" value="{{ __('City') }}" required="true"/>
                    @php
                        $cities = \App\Models\City::with("country")
                            ->get()
                            ->map(function ($city) {
                                return [
                                    'id' => $city->id,
                                    'name' => $city->getNameWithCountry(),
                                ];
                            });
                    @endphp
                    <x-basic-alpine-dropdown-with-searcher name='city' :options="$cities"/>
                    <div>
                        @error('city') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="w-1/2">
                    <x-label for="company" value="{{ __('Company') }}" required="true"/>
                    <livewire:company-registration/>
                    <div>
                        @error('company') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <livewire:industry-segments-registration/>
            <div class="flex mt-4">
                <div class="w-full">
                    <x-label for="needs" value="{{ __('How can BOPS help you?') }}"/>
                    @php
                        $needs = \App\Models\Need::all()
                            ->map(function ($need) {
                                return [
                                    'id' => $need->id,
                                    'name' => $need->description,
                                ];
                            });
                    @endphp
                    <x-basic-alpine-dropdown-with-searcher name='needs' :options="$needs"/>
                    <div>
                        @error('needs') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <div class="flex mt-4">
                <div class="w-1/2 mr-4">
                    <x-label for="password" value="{{ __('Password') }}"/>
                    <x-input id="password" type="password" name="password"
                        @class([
                            'border-red-500 rounded-md shadow-sm w-full mt-1' => $errors->has('password'),
                            'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1 block' => !$errors->has('password'),
                        ]) />
                    <div>
                        @error('password') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="w-1/2">
                    <x-label for="password_confirmation" value="{{ __('Confirm Password') }}"/>
                    <x-input id="password_confirmation" type="password" name="password_confirmation"
                        @class([
                            'border-red-500 rounded-md shadow-sm w-full mt-1' => $errors->has('password_confirmation'),
                            'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1 block' => !$errors->has('password_confirmation'),
                        ]) />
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
