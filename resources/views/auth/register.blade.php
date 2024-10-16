<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <div class="md:mt-2">
                <x-authentication-card-logo/>
            </div>
        </x-slot>

        <form method="POST" action="{{ route('register') }}" autocomplete="off" class="space-y-6 -mt-6">
            @csrf
            <div class="md:flex space-y-4 md:space-y-0 md:space-x-4">
                <div class="w-full md:w-1/2">
                    <flux:input wire:model="name" label="{{ __('Name') }}" :badge="__('Required')"
                                :value="old('name')"/>
                </div>
                <div class="w-full md:w-1/2">
                    <flux:input wire:model="lastname" label="{{ __('Lastname') }}" :badge="__('Required')"
                                :value="old('lastname')"/>
                </div>
            </div>

            <div class="md:flex space-y-4 md:space-y-0 md:space-x-4">
                <div class="w-full md:w-1/2">
                    <flux:input wire:model="email" type="email" label="{{ __('Email') }}" :badge="__('Required')"
                                descriptionTrailing="*{{ __('You must enter your personal email') }}" :value="old('email')"/>
                </div>
                <div class="w-full md:w-1/2">
                    <flux:field>
                        <flux:label :badge="__('Required')">{{ __('Company') }}</flux:label>

                        <x-registration.company-dropdown/>

                        <flux:error name="company_name" />
                    </flux:field>

                </div>
            </div>
            <div id="serviceSegmentBlock" x-data @hide-industry.window="$('#serviceSegmentBlock').slideUp(150)"
                 @choose-industry.window="$('#serviceSegmentBlock').slideDown(300)"
                 @class(['space-y-6', 'hidden' => !is_null(old('company_id')) && is_numeric(old('company_id')) ])>
                <flux:select wire:model="industry_id" :label="__('Industry')"
                             x-on:change="$dispatch('industry-changed', { id: $el.value })">
                    <option value="">{{ __('- Please choose an option -') }}</option>
                    @foreach(App\Models\Industry::orderBy('name')->get() as $industry)
                        @if($industry->id == old('industry_id'))
                            <flux:option value="{{ $industry->id }}" selected>{{ $industry->name }}</flux:option>
                        @else
                            <flux:option value="{{ $industry->id }}">{{ $industry->name }}</flux:option>
                        @endif
                    @endforeach
                </flux:select>

                <flux:field>
                    <flux:label>{{ __('Segments') }}</flux:label>

                    <livewire:segment-dropdown :industry_id="old('industry_id')"/>
                </flux:field>
            </div>

            <flux:field>
                <flux:label>{{ __('How can BOPS help you?') }}</flux:label>

                <div class="flex flex-col md:flex-row space-y-2 md:space-y-0 md:space-x-4">
                    <div class="flex flex-row border border-gray-200 rounded p-3 w-full md:w-1/2">
                        <div class="flex items-center h-5">
                            <input id="user_type_buyer" aria-describedby="user_type_buyer_text" type="radio" value="buyer"
                                   name="user_type" @checked(old('user_type', 'buyer') === 'buyer')
                                   class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 focus:ring-2">
                        </div>
                        <div class="ms-2 text-sm">
                            <label for="helper-radio"
                                   class="font-medium text-gray-900">{{ __('I am a Buyer') }}</label>
                            <p id="helper-radio-text"
                               class="text-xs font-normal text-gray-500">{{ __('I am looking for connect with B2B suppliers') }}</p>
                        </div>
                    </div>
                    <div class="flex flex-row border border-gray-200 rounded p-3 w-full md:w-1/2">
                        <div class="flex items-center h-5">
                            <input id="user_type_seller" aria-describedby="user_type_seller_text" type="radio" value="seller"
                                   name="user_type" @checked(old('user_type', 'buyer') === 'seller')
                                   class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 focus:ring-2">
                        </div>
                        <div class="ms-2 text-sm">
                            <label for="helper-radio"
                                   class="font-medium text-gray-900">{{ __('I am a Seller') }}</label>
                            <p id="helper-radio-text"
                               class="text-xs font-normal text-gray-500">{{ __('I am looking for connect with B2B customers') }}</p>
                        </div>
                    </div>
                </div>

                <flux:error name="user_type" />
            </flux:field>

            <div class="flex flex-row space-x-4">
                <div class="w-1/2">
                    <flux:input wire:model="password" type="password" label="{{ __('Password') }}" :badge="__('Required')"/>
                </div>
                <div class="w-1/2">
                    <flux:input wire:model="password_confirmation" type="password" label="{{ __('Confirm Password') }}"
                                :badge="__('Required')"/>
                </div>
            </div>

            @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                <div>
                    <x-label for="terms">
                        <div class="flex items-center">
                            <x-checkbox name="terms" id="terms" :checked="old('terms')"/>
                            <div class="ml-2 text-zinc-800 dark:text-white">
                                {!! __('I agree to the :terms_of_service and :privacy_policy', [
                                        'terms_of_service' => '<a target="_blank" href="'.route('terms.show').'" class="underline text-sm text-[#336699] hover:text-cyan-600">'.__('Terms of Service').'</a>',
                                        'privacy_policy' => '<a target="_blank" href="'.route('policy.show').'" class="underline text-sm text-[#336699] hover:text-cyan-600">'.__('Privacy Policy').'</a>',
                                ]) !!}
                            </div>
                        </div>
                    </x-label>
                    <flux:error name="terms" />
                </div>
            @endif

            <div class="flex items-center justify-end mt-4 space-x-2">
                <flux:button variant="ghost" href="{{ route('login') }}" class="!text-[#336699]">{{ __('Already registered?') }}</flux:button>
                <x-button type="submit">{{ __('Register') }}</x-button>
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
