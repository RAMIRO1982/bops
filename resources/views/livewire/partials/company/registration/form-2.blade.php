<x-dialog-modal wire:model.live="showModal">
    <x-slot name="title">
        {{ __('Company Details') }}
    </x-slot>

    <x-slot name="content">
        <div class="flex mt-4">
            <div class="w-1/2 mr-4">
                <x-label for="website" value="{{ __('Website') }}" required="true"/>
                <x-input id="website" type="text" name="website" wire:model="form.website"
                         wire:change.debounce.500ms="saveCompany" autofocus autocomplete="off"
                    @class([
                       'block mt-1 w-full border-red-500' => $errors->has('form.website'),
                       'block mt-1 w-full' => !$errors->has('form.website'),
                    ])
                />
                <div>
                    @error('form.website') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="w-1/2">
                <x-label for="public" value="{{ __('Company Type') }}" required="true"/>
                <x-combo wire:model="form.public" wire:change.debounce.500ms="saveCompany" id="public" name="public"
                    @class([
                       'border-red-500 rounded-md shadow-sm w-full mt-1' => $errors->has('form.public'),
                       'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1' => !$errors->has('form.public'),
                    ])
                >
                    <option value="">{{ __('- Please choose an option -') }}</option>
                    <option value="0">{{ __('Private') }}</option>
                    <option value="1">{{ __('Public') }}</option>
                </x-combo>
                <div>
                    @error('form.public') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <div class="flex mt-4">
            <div class="w-1/2 mr-4">
                <x-label for="foundation_id" value="{{ __('Foundation Year') }}" required="true"/>
                <x-combo id="foundation_id" name="foundation_id" wire:model="form.foundation_id"
                         wire:change.debounce.500ms="saveCompany"
                    @class([
                       'block mt-1 w-full border-red-500' => $errors->has('form.foundation_id'),
                       'block mt-1 w-full' => !$errors->has('form.foundation_id'),
                    ])
                >
                    <option value="">{{ __('- Please choose an option -') }}</option>
                    @foreach($foundations as $foundation)
                        <option
                            value="{{ $foundation->id }}" {{ $foundation->id == $form->foundation_id  ? 'selected' : '' }}>{{ $foundation->description }}</option>
                    @endforeach
                </x-combo>
                <div>
                    @error('form.foundation_id') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="w-1/2">
                <x-label for="type_clients" value="{{ __('Type of Clients') }}" required="true"/>
                <x-combo id="type_clients" name="type_clients" wire:model="form.type_clients"
                         wire:change.debounce.500ms="saveCompany"
                    @class([
                       'border-red-500 rounded-md shadow-sm w-full mt-1' => $errors->has('form.type_clients'),
                       'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1' => !$errors->has('form.type_clients'),
                    ])
                >
                    <option value="">{{ __('- Please choose an option -') }}</option>
                    <option value="B2C">B2C</option>
                    <option value="B2B">B2B</option>
                    <option value="B2B+B2C">B2B+B2C</option>
                </x-combo>
                <div>
                    @error('form.type_clients') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <div class="flex mt-4">
            <div class="w-1/2 mr-4">
                <x-label for="industry" value="{{ __('Industry') }}" required="true"/>
                <x-combo id="industry" name="industry" wire:model="form.industry"
                         wire:change="updateSegments"
                    @class([
                       'block mt-1 w-full border-red-500' => $errors->has('form.industry'),
                       'block mt-1 w-full' => !$errors->has('form.industry'),
                    ])
                >
                    <option value="">{{ __('- Please choose an option -') }}</option>
                    @foreach($industries as $industry)
                        <option
                            value="{{ $industry->id }}" {{ $industry->id == $form->industry  ? 'selected' : '' }}>{{ $industry->name }}</option>
                    @endforeach
                </x-combo>
                <div>
                    @error('form.industry') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="w-1/2">
                <x-label for="Segments" value="{{ __('Segments') }}" required="true"/>
                @include('livewire.partials.company.registration.segments-combobox', [
                    'options' => $segments,
                    'selected' => $form->segments
                ])
                <div>
                    @error('form.segments') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <div class="flex mt-4">
            <div class="w-full">
                <x-label for="description" value="{{ __('Description') }}" required="true"/>
                <x-textarea id="description" class="block mt-1 w-full" name="description" wire:model="form.description"
                            wire:change.debounce.500ms="saveCompany" rows="4"
                    @class([
                       'block mt-1 w-full border-red-500' => $errors->has('form.description'),
                       'block mt-1 w-full' => !$errors->has('form.description'),
                    ])/>
                <div>
                    @error('form.description') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>
    </x-slot>

    <x-slot name="footer">
        <x-secondary-button wire:click="remindMeLater" wire:loading.attr="disabled">
            {{ __('Remind me later') }}
        </x-secondary-button>

        <x-button class="ml-4" wire:click="nextRegistrationForm" wire:loading.attr="disabled">
            {{ __('Next') }}
        </x-button>
    </x-slot>
</x-dialog-modal>
