<div>
    <x-form-section submit="save">
        <x-slot name="title">
            {{ __('Company Information') }}
        </x-slot>

        <x-slot name="description">
            {{ __('Update your account\'s company information.') }}
        </x-slot>

        <x-slot name="form">

            <div class="col-span-3">
                <x-label for="name" value="{{ __('Name') }}" required="true"/>
                <x-input id="name" type="text" class="mt-1 block w-full" wire:model="form.name" required
                         autocomplete="off"
                         :disabled="auth()->id() !== auth()->user()->company->user_id" @class(['mt-1', 'block', 'w-full', 'bg-gray-200' => auth()->id() !== auth()->user()->company->user_id]) />
                <x-input-error for="form.name" class="mt-2"/>
            </div>

            <div class="col-span-3">
                <x-label for="public" value="{{ __('Type') }}"/>
                <x-combo id="public" class="mt-1 block w-full" wire:model="form.public" required autocomplete="off"
                         :disabled="auth()->id() !== auth()->user()->company->user_id" @class(['mt-1', 'block', 'w-full', 'bg-gray-200' => auth()->id() !== auth()->user()->company->user_id])>
                    <option value="">- Choose an option -</option>
                    <option value="1">Public</option>
                    <option value="0">Private</option>
                </x-combo>
                <x-input-error for="form.public" class="mt-2"/>
            </div>

            <div class="col-span-3">
                <x-label for="industry" value="{{ __('Industry') }}" />
                <x-combo id="industry" wire:model.blur="form.industry" wire:change="updateSegments"
                    class="block mt-1 w-full" autocomplete="off"
                    :disabled="auth()->id() !== auth()->user()->company->user_id"
                    @class(['mt-1', 'block', 'w-full', 'bg-gray-200' => auth()->id() !== auth()->user()->company->user_id])
                >
                    <option value="">{{ __('- Please choose an option -') }}</option>
                    @foreach($industries as $industry)
                        <option
                            value="{{ $industry->id }}" {{ $industry->id == $form->industry  ? 'selected' : '' }}>{{ $industry->name }}</option>
                    @endforeach
                </x-combo>
                <x-input-error for="form.industry" class="mt-2"/>
            </div>

            <div class="col-span-3">
                <x-label for="segments" value="{{ __('Segments') }}" />
                <x-livewire-combobox-multiple :options="$segments" :selected="$form->segments" name="segments" :disabled="auth()->id() !== auth()->user()->company->user_id" />
                <style>
                    .select2.select2-container.select2-container--default {
                        width: 365px !important;
                    }
                </style>
                <x-input-error for="form.segments" class="mt-2"/>
            </div>

            <div class="col-span-3">
                <x-label for="activities" value="{{ __('Activities') }}" />
                <x-livewire-combobox-multiple :options="$activities" :selected="$form->activities" name="activities" :disabled="auth()->id() !== auth()->user()->company->user_id" />
                <style>
                    .select2.select2-container.select2-container--default {
                        width: 365px !important;
                    }
                </style>
                <x-input-error for="form.activities" class="mt-2"/>
            </div>

            <div class="col-span-3">
                <x-label for="locations" value="{{ __('Locations') }}" />
                <x-livewire-combobox-multiple :options="$locations" :selected="$form->locations" name="locations" :disabled="auth()->id() !== auth()->user()->company->user_id" />
                <style>
                    .select2.select2-container.select2-container--default {
                        width: 365px !important;
                    }
                </style>
                <x-input-error for="form.locations" class="mt-2"/>
            </div>

            <div class="col-span-3">
                <x-label for="coverages" value="{{ __('Coverage') }}" />
                <x-livewire-combobox-multiple :options="$coverages" :selected="$form->coverages" name="coverages" :disabled="auth()->id() !== auth()->user()->company->user_id" />
                <style>
                    .select2.select2-container.select2-container--default {
                        width: 365px !important;
                    }
                </style>
                <x-input-error for="form.coverages" class="mt-2"/>
            </div>

            <div class="col-span-3">
                <x-label for="products" value="{{ __('Products and Services') }}"/>
                <x-livewire-combobox-multiple :options="$products" :selected="$form->products" name="products" :disabled="auth()->id() !== auth()->user()->company->user_id" />
                <style>
                    .select2.select2-container.select2-container--default {
                        width: 365px !important;
                    }
                </style>
                <x-input-error for="form.products" class="mt-2"/>
            </div>

            <div class="col-span-3">
                <x-label for="clients" value="{{ __('Clients') }}" />
                <x-livewire-combobox-multiple :options="$clients" :selected="$form->clients" name="clients" :disabled="auth()->id() !== auth()->user()->company->user_id" />
                <style>
                    .select2.select2-container.select2-container--default {
                        width: 365px !important;
                    }
                </style>
                <x-input-error for="form.clients" class="mt-2"/>
            </div>

            <div class="col-span-3">
                <x-label for="business_challenges" value="{{ __('Business challenges and opportunities') }}"/>
                <x-livewire-combobox-multiple :options="$businessChallenges" :selected="$form->business_challenges"
                                              name="business_challenges" :disabled="auth()->id() !== auth()->user()->company->user_id" />
                <style>
                    .select2.select2-container.select2-container--default {
                        width: 365px !important;
                    }
                </style>
                <x-input-error for="form.business_challenges" class="mt-2"/>
            </div>

            <div class="col-span-3">
                <x-label for="purchasing_challenges"
                         value="{{ __('Purchasing team challenges and opportunities') }}"/>
                <x-livewire-combobox-multiple :options="$purchasingChallenges" :selected="$form->purchasing_challenges"
                                              name="purchasing_challenges" :disabled="auth()->id() !== auth()->user()->company->user_id" />
                <style>
                    .select2.select2-container.select2-container--default {
                        width: 365px !important;
                    }
                </style>
                <x-input-error for="form.purchasing_challenges" class="mt-2"/>
            </div>

            <div class="col-span-3">
                <x-label for="sales_challenges"
                         value="{{ __('Sales team challenges and opportunities') }}"/>
                <x-livewire-combobox-multiple :options="$salesChallenges" :selected="$form->sales_challenges"
                                              name="sales_challenges" :disabled="auth()->id() !== auth()->user()->company->user_id" />
                <style>
                    .select2.select2-container.select2-container--default {
                        width: 365px !important;
                    }
                </style>
                <x-input-error for="form.sales_challenges" class="mt-2"/>
            </div>

            <div class="col-span-3">
                <x-label for="certifications" value="{{ __('Certifications') }}" />
                <x-livewire-combobox-multiple :options="$certifications" :selected="$form->certifications"
                                              name="certifications" :disabled="auth()->id() !== auth()->user()->company->user_id" />
                <style>
                    .select2.select2-container.select2-container--default {
                        width: 365px !important;
                    }
                </style>
                <x-input-error for="form.certifications" class="mt-2"/>
            </div>

            <div class="col-span-3">
                <x-label for="payments" value="{{ __('Payment terms') }}"/>
                <x-livewire-combobox-multiple :options="$payments" :selected="$form->payments"
                                              name="payments" :disabled="auth()->id() !== auth()->user()->company->user_id" />
                <style>
                    .select2.select2-container.select2-container--default {
                        width: 365px !important;
                    }
                </style>
                <x-input-error for="form.payments" class="mt-2"/>
            </div>

            <div class="col-span-4">
                <x-label for="website" value="{{ __('Website') }}"/>
                <x-input id="website" type="text" class="mt-1 block w-full" wire:model="form.website" autocomplete="off"
                    :disabled="auth()->id() !== auth()->user()->company->user_id"
                    @class(['mt-1', 'block', 'w-full', 'bg-gray-200' => auth()->id() !== auth()->user()->company->user_id])
                />
                <x-input-error for="form.website" class="mt-2"/>
            </div>

            <div class="col-span-2 mt-8">
                <x-label for="multinational" value="{{ __('Multinational') }}:" class="w-fit block float-left mr-2"/>
                <x-checkbox id="multinational" wire:model="form.multinational" class="block float-left mt-0.5"
                    :disabled="auth()->id() !== auth()->user()->company->user_id"
                    :checked="$form->multinational === 1" :value="$form->multinational === 1"
                    @class(['block', 'float-left', 'mt-0.5', 'bg-gray-200' => auth()->id() !== auth()->user()->company->user_id])
                />
            </div>

            <div class="col-span-3">
                <x-label for="foundation_year" value="{{ __('Foundation') }}"/>
                <x-input id="foundation_year" type="number" max="{{ date('Y') }}" class="mt-1 block w-full"
                    wire:model="form.foundation_year" autocomplete="off"
                    :disabled="auth()->id() !== auth()->user()->company->user_id"
                    @class(['mt-1', 'block', 'w-full', 'bg-gray-200' => auth()->id() !== auth()->user()->company->user_id])
                />
                <x-input-error for="form.foundation_year" class="mt-2"/>
            </div>

            <div class="col-span-3">
                <x-label for="type_clients" value="{{ __('Clients Type') }}"/>
                <x-combo id="type_clients" class="mt-1 block w-full" wire:model="form.type_clients" required
                    :disabled="auth()->id() !== auth()->user()->company->user_id"
                    @class(['mt-1', 'block', 'w-full', 'bg-gray-200' => auth()->id() !== auth()->user()->company->user_id])
                >
                    <option value="">- Choose an option -</option>
                    <option value="B2B">B2B</option>
                    <option value="B2C">B2C</option>
                    <option value="B2B+B2C">B2B+B2C</option>
                </x-combo>
                <x-input-error for="form.type_clients" class="mt-2"/>
            </div>

            <div class="col-span-3">
                <x-label for="sales" value="{{ __('Last year sales (USD)') }}"/>
                <x-input id="sales" type="number" min="0" class="mt-1 block w-full" wire:model="form.sales"
                    :disabled="auth()->id() !== auth()->user()->company->user_id"
                    @class(['mt-1', 'block', 'w-full', 'bg-gray-200' => auth()->id() !== auth()->user()->company->user_id])
                />
                <x-input-error for="form.sales" class="mt-2"/>
            </div>

            <div class="col-span-3">
                <x-label for="employees" value="{{ __('Employees') }}"/>
                <x-input id="employees" type="number" min="0" class="mt-1 block w-full" wire:model="form.employees"
                    :disabled="auth()->id() !== auth()->user()->company->user_id"
                    @class(['mt-1', 'block', 'w-full', 'bg-gray-200' => auth()->id() !== auth()->user()->company->user_id])
                />
                <x-input-error for="form.employees" class="mt-2"/>
            </div>

            <div class="col-span-3">
                <x-label for="tax_id" value="{{ __('Tax ID') }}"/>
                <x-input id="tax_id" type="text" class="mt-1 block w-full" wire:model="form.tax_id"
                    :disabled="auth()->id() !== auth()->user()->company->user_id"
                    @class(['mt-1', 'block', 'w-full', 'bg-gray-200' => auth()->id() !== auth()->user()->company->user_id])
                />
                <x-input-error for="form.tax_id" class="mt-2"/>
            </div>

            <div class="col-span-3">
                <x-label for="address" value="{{ __('Address') }}"/>
                <x-input id="address" type="text" class="mt-1 block w-full" wire:model="form.address"
                    :disabled="auth()->id() !== auth()->user()->company->user_id"
                    @class(['mt-1', 'block', 'w-full', 'bg-gray-200' => auth()->id() !== auth()->user()->company->user_id])
                />
                <x-input-error for="form.address" class="mt-2"/>
            </div>

            <div class="col-span-6">
                <x-label for="video_link" value="{{ __('Video Link') }}"/>
                <x-input id="video_link" type="text" class="mt-1 block w-full" wire:model="form.video_link"
                    :disabled="auth()->id() !== auth()->user()->company->user_id"
                    @class(['mt-1', 'block', 'w-full', 'bg-gray-200' => auth()->id() !== auth()->user()->company->user_id])
                />
                <x-input-error for="form.video_link" class="mt-2"/>
            </div>

            <div class="col-span-6">
                <x-label for="differential" value="{{ __('Differential between the company and its competitors ') }}"/>
                <x-textarea id="differential" class="mt-1 block w-full" wire:model="form.differential" rows="5"
                    :disabled="auth()->id() !== auth()->user()->company->user_id"
                    @class(['mt-1', 'block', 'w-full', 'bg-gray-200' => auth()->id() !== auth()->user()->company->user_id])
                />
                <x-input-error for="form.differential" class="mt-2"/>
            </div>

            <div class="col-span-6">
                <x-label for="description" value="{{ __('Description') }}"/>
                <x-textarea id="description" class="mt-1 block w-full" wire:model="form.description" rows="5"
                    @disabled="auth()->id() !== auth()->user()->company->user_id"
                    @class(['mt-1', 'block', 'w-full', 'bg-gray-200' => auth()->id() !== auth()->user()->company->user_id])
                />
                <x-input-error for="form.description" class="mt-2"/>
            </div>
            <div class="col-span-6">
                <x-label for="logo" value="{{ __('Logo') }}"/>
                @if ($form->logo)
                    <img src="{{ $form->logo->temporaryUrl() }}" alt="logo" class="h-24 w-24 mb-4"/>
                @elseif(auth()->user()->company->logo)
                    <img src="{{ Storage::disk('s3')->url(auth()->user()->company->logo) }}" alt="logo"
                         class="h-24 w-24 mb-4"/>
                @endif
                <input type="file" wire:model="form.logo" @disabled(auth()->id() !== auth()->user()->company->user_id) />
                <div wire:loading wire:target="form.logo">
                    <svg aria-hidden="true"
                         class="inline w-6 h-6 text-gray-200 animate-spin dark:text-gray-600 fill-blue-600"
                         viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z"
                            fill="currentColor"/>
                        <path
                            d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z"
                            fill="currentFill"/>
                    </svg>
                </div>
            </div>
        </x-slot>

        <x-slot name="actions">
            <x-action-message class="mr-3" on="saved">
                {{ __('Company stored successfully!') }}
            </x-action-message>

            <x-button wire:loading.attr="disabled" :disabled="auth()->id() !== auth()->user()->company->user_id">
                <div wire:loading class="mr-2">
                    <svg aria-hidden="true"
                         class="inline w-6 h-6 text-gray-200 animate-spin dark:text-gray-600 fill-blue-600"
                         viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z"
                            fill="currentColor"/>
                        <path
                            d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z"
                            fill="currentFill"/>
                    </svg>
                </div>
                {{ __('Save') }}
            </x-button>
        </x-slot>
    </x-form-section>
</div>
