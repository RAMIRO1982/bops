<x-form-section submit="updateProfileInformation">
    <x-slot name="title">
        {{ __('Profile Information') }}
    </x-slot>

    <x-slot name="description">
        {{ __('Update your account\'s profile information and email address.') }}
    </x-slot>

    <x-slot name="form">
        <!-- Profile Photo -->
        @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
            <div x-data="{photoName: null, photoPreview: null}" class="col-span-6 sm:col-span-4">
                <!-- Profile Photo File Input -->
                <input type="file" class="hidden"
                       wire:model.live="photo"
                       x-ref="photo"
                       x-on:change="
                                    photoName = $refs.photo.files[0].name;
                                    const reader = new FileReader();
                                    reader.onload = (e) => {
                                        photoPreview = e.target.result;
                                    };
                                    reader.readAsDataURL($refs.photo.files[0]);
                            "/>

                <x-label for="photo" value="{{ __('Photo') }}"/>

                <!-- Current Profile Photo -->
                <div class="mt-2" x-show="! photoPreview">
                    <img src="{{ $this->user->profile_photo_url }}" alt="{{ $this->user->name }}"
                         class="rounded-full h-20 w-20 object-cover">
                </div>

                <!-- New Profile Photo Preview -->
                <div class="mt-2" x-show="photoPreview" style="display: none;">
                    <span class="block rounded-full w-20 h-20 bg-cover bg-no-repeat bg-center"
                          x-bind:style="'background-image: url(\'' + photoPreview + '\');'">
                    </span>
                </div>

                <x-secondary-button class="mt-2 mr-2" type="button" x-on:click.prevent="$refs.photo.click()">
                    {{ __('Select A New Photo') }}
                </x-secondary-button>

                @if ($this->user->profile_photo_path)
                    <x-secondary-button type="button" class="mt-2" wire:click="deleteProfilePhoto">
                        {{ __('Remove Photo') }}
                    </x-secondary-button>
                @endif

                <x-input-error for="photo" class="mt-2"/>
            </div>
        @endif

        <!-- Name -->
        <div class="col-span-3">
            <x-label for="name" value="{{ __('Name') }}" required="true"/>
            <x-input id="name" type="text" class="mt-1 block w-full" wire:model="state.name" required
                     autocomplete="name"/>
            <x-input-error for="name" class="mt-2"/>
        </div>

        <!-- Email -->
        <div class="col-span-3">
            <x-label for="email" value="{{ __('Email') }}" required="true"/>
            <x-input id="email" type="email" class="mt-1 block w-full" wire:model="state.email" required
                     autocomplete="username"/>
            <x-input-error for="email" class="mt-2"/>

            @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::emailVerification()) && ! $this->user->hasVerifiedEmail())
                <p class="text-sm mt-2">
                    {{ __('Your email address is unverified.') }}

                    <button type="button"
                            class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                            wire:click.prevent="sendEmailVerification">
                        {{ __('Click here to re-send the verification email.') }}
                    </button>
                </p>

                @if ($this->verificationLinkSent)
                    <p class="mt-2 font-medium text-sm text-green-600">
                        {{ __('A new verification link has been sent to your email address.') }}
                    </p>
                @endif
            @endif
        </div>

        <!-- Locale -->
        <div class="col-span-3">
            <x-label for="locale" value="{{ __('Language') }}" required="true"/>
            <x-combo id="locale" type="text" class="mt-1 block w-full" wire:model="state.locale"
                     required
                     autocomplete="city_id">
                <option value="">{{ __('- Please choose an option -') }}</option>
                    <option value="es">{{ __('Spanish') }}</option>
                    <option value="en">{{ __('English') }}</option>
            </x-combo>
            <x-input-error for="city_id" class="mt-2"/>
        </div>

        <!-- City -->
        <div class="col-span-3">
            <x-label for="city_id" value="{{ __('City') }}" required="true"/>
            <x-combo id="city_id" type="text" class="mt-1 block w-full" wire:model="state.city_id"
                     required
                     autocomplete="city_id">
                <option value="">{{ __('- Please choose an option -') }}</option>
                @foreach(\App\Models\City::orderBy('name')->get() as $city)
                    <option value="{{ $city->id }}">{{ $city->name }}</option>
                @endforeach
            </x-combo>
            <x-input-error for="city_id" class="mt-2"/>
        </div>

        <!-- Whatsapp -->
        <div class="col-span-3">
            <x-label for="whatsapp" value="{{ __('Whatsapp') }}" required="true"/>
            <x-input id="whatsapp" type="text" class="mt-1 block w-full" wire:model="state.whatsapp" required
                     autocomplete="whatsapp"/>
            <x-input-error for="whatsapp" class="mt-2"/>
        </div>

        <!-- Phone -->
        <div class="col-span-3">
            <x-label for="phone" value="{{ __('Phone') }}"/>
            <x-input id="phone" type="text" class="mt-1 block w-full" wire:model="state.phone"
                     autocomplete="phone"/>
            <x-input-error for="phone" class="mt-2"/>
        </div>

        <!-- Company -->
        <div class="col-span-3">
            <x-label for="company_id" value="{{ __('Company') }}" required="true" />
            <x-combo id="company_id" type="text" class="mt-1 block w-full" wire:model="state.company_id"
                     required
                     autocomplete="company_id">
                <option value="">Select a company</option>
                @foreach(\App\Models\Company::orderBy('name')->get() as $company)
                    <option value="{{ $company->id }}">{{ $company->name }}</option>
                @endforeach
            </x-combo>
            <x-input-error for="company_id" class="mt-2"/>
        </div>

        <!-- Company Position -->
        <div class="col-span-3">
            <x-label for="position_id" value="{{ __('Company Position') }}"/>
            <x-combo id="position_id" type="text" class="mt-1 block w-full" wire:model="state.position_id"
                     autocomplete="position_id">
                <option value="">{{ __('- Please choose an option -') }}</option>
                @foreach(\App\Models\Position::orderBy('name')->get() as $position)
                    <option value="{{ $position->id }}">{{ $position->name }}</option>
                @endforeach
            </x-combo>
            <x-input-error for="position_id" class="mt-2"/>
        </div>

        <!-- Company Department -->
        <div class="col-span-3">
            <x-label for="department_id" value="{{ __('Company Department') }}"/>
            <x-combo id="department_id" type="text" class="mt-1 block w-full" wire:model="state.department_id"
                     autocomplete="department_id">
                <option value="">{{ __('- Please choose an option -') }}</option>
                @foreach(\App\Models\Department::orderBy('name')->get() as $department)
                    <option value="{{ $department->id }}">{{ $department->name }}</option>
                @endforeach
            </x-combo>
            <x-input-error for="department_id" class="mt-2"/>
        </div>

        <div class="col-span-full">
            @if(auth()->user()->need->type === 'buyer')
                <livewire:purchasing-segments>
            @endif
        </div>
    </x-slot>

    <x-slot name="actions">
        <x-action-message class="mr-3" on="saved">
            {{ __('Profile stored successfully!') }}
        </x-action-message>

        <span x-data="{}" x-init="@this.on('saved', () => { setTimeout(() => { window.location.reload() }, 2000); })">  </span>
        <x-button wire:loading.attr="disabled" wire:target="photo">
            {{ __('Save') }}
        </x-button>
    </x-slot>
</x-form-section>
