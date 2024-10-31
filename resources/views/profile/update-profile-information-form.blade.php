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

                <x-secondary-button type="button" class="mt-2 mr-2" type="button" x-on:click.prevent="$refs.photo.click()">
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
            <flux:input :label="__('Name')" :badge="__('Required')" wire:model="state.name" />
            <x-input-error for="name" class="mt-2"/>
        </div>

        <!-- Email -->
        <div class="col-span-3">
            <flux:input :label="__('Email')" :badge="__('Required')" wire:model="state.email" type="email" />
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
            <flux:select wire:model="state.locale" :label="__('Language')" :badge="__('Required')">
                <flux:option value="">{{ __('- Please choose an option -') }}</flux:option>
                <flux:option value="es">{{ __('Spanish') }}</flux:option>
                <flux:option value="en">{{ __('English') }}</flux:option>
            </flux:select>
            <x-input-error for="locale" class="mt-2"/>
        </div>

        <!-- City -->
        <div class="col-span-3">
            <flux:select wire:model="state.city_id" :label="__('City')" :badge="__('Required')">
                <flux:option value="">{{ __('- Please choose an option -') }}</flux:option>
                @foreach(\App\Models\City::orderBy('name')->get() as $city)
                    <flux:option value="{{ $city->id }}">{{ $city->name }}</flux:option>
                @endforeach
            </flux:select>
            <x-input-error for="city_id" class="mt-2"/>
        </div>

        <!-- Whatsapp -->
        <div class="col-span-3">
            <flux:input :label="__('Whatsapp')" :badge="__('Required')" wire:model="state.whatsapp" />
            <x-input-error for="whatsapp" class="mt-2"/>
        </div>

        <!-- Phone -->
        <div class="col-span-3">
            <flux:input :label="__('Phone')" :badge="__('Required')" wire:model="state.phone" />
            <x-input-error for="phone" class="mt-2"/>
        </div>

        <div class="col-span-3">
            <flux:select wire:model="state.community_id" :label="__('Community')" :badge="__('Required')">
                <flux:option value="">{{ __('- Please choose an option -') }}</flux:option>
                @foreach(\App\Models\Community::orderBy('name')->get() as $community)
                    <flux:option value="{{ $community->id }}">{{ $community->name }}</flux:option>
                @endforeach
            </flux:select>
            <x-input-error for="community_id" class="mt-2"/>
        </div>

        <!-- Company -->
        <div class="col-span-3">
            <flux:select wire:model="state.company_id" :label="__('Company')" :badge="__('Required')">
                <flux:option value="">{{ __('- Please choose an option -') }}</flux:option>
                @foreach(\App\Models\Company::orderBy('name')->get() as $company)
                    <flux:option value="{{ $company->id }}">{{ $company->name }}</flux:option>
                @endforeach
            </flux:select>
            <x-input-error for="company_id" class="mt-2"/>
        </div>

        <!-- Company Position -->
        <div class="col-span-3">
            <flux:select wire:model="state.position_id" :label="__('Company Position')">
                <flux:option value="">{{ __('- Please choose an option -') }}</flux:option>
                @foreach(\App\Models\Position::orderBy('name')->get() as $position)
                    <flux:option value="{{ $position->id }}">{{ $position->name }}</flux:option>
                @endforeach
            </flux:select>
            <x-input-error for="position_id" class="mt-2"/>
        </div>

        <!-- Company Department -->
        <div class="col-span-3">
            <flux:select wire:model="state.department_id" :label="__('Company Department')">
                <flux:option value="">{{ __('- Please choose an option -') }}</flux:option>
                @foreach(\App\Models\Department::orderBy('name')->get() as $department)
                    <flux:option value="{{ $department->id }}">{{ $department->name }}</flux:option>
                @endforeach
            </flux:select>
            <x-input-error for="department_id" class="mt-2"/>
        </div>

        <div class="col-span-full">
            @if(auth()->user()->isBuyer())
                <livewire:purchasing-segments>
            @endif
        </div>
    </x-slot>

    <x-slot name="actions">
        <x-action-message class="mr-3" on="saved">
            {{ __('Profile stored successfully!') }}
        </x-action-message>

        <span x-data x-init="@this.on('saved', () => { setTimeout(() => { window.location.reload() }, 2000); })">  </span>
        <x-button type="submit" wire:loading.attr="disabled" wire:target="photo">
            {{ __('Save') }}
        </x-button>
    </x-slot>
</x-form-section>
