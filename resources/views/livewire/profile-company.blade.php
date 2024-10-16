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
                <flux:input wire:model="form.name" :label="__('Name')" :badge="__('Required')"
                            :disabled="auth()->id() !== auth()->user()->company->user_id"
                     />
            </div>

            <div class="col-span-3">
                <flux:radio.group wire:model="form.public" :label="__('Company Type')"
                                  :disabled="auth()->id() !== auth()->user()->company->user_id">
                    <flux:radio value="1" :label="__('Public')" />
                    <flux:radio value="0" :label="__('Private')" />
                </flux:radio.group>
            </div>

            <div class="col-span-full md:col-span-3">
                <flux:select wire:model="form.industry" wire:change="updateSegments" :label="__('Industry')"
                             :disabled="auth()->id() !== auth()->user()->company->user_id">
                    <flux:option value="">{{ __('- Please choose an option -') }}</flux:option>
                    @foreach($industries as $industry)
                        <flux:option value="{{ $industry->id }}">{{ $industry->name }}</flux:option>
                    @endforeach
                </flux:select>
            </div>

            <div class="col-span-full md:col-span-3">
                <flux:field>
                    <flux:label>{{ __('Segments') }}</flux:label>

                    <x-livewire-combobox-multiple :options="$segments" :selected="$form->segments" name="segments"
                                                  :disabled="auth()->id() !== auth()->user()->company->user_id" />

                    <flux:error name="form.segments" />
                </flux:field>
            </div>

            <div class="col-span-full md:col-span-3">
                <flux:field>
                    <flux:label>{{ __('Activities') }}</flux:label>

                    <x-livewire-combobox-multiple :options="$activities" :selected="$form->activities" name="activities"
                                                  :disabled="auth()->id() !== auth()->user()->company->user_id" />

                    <flux:error name="form.activities" />
                </flux:field>
            </div>

            <div class="col-span-full md:col-span-3">
                <flux:field>
                    <flux:label>{{ __('Locations') }}</flux:label>

                    <x-livewire-combobox-multiple :options="$locations" :selected="$form->locations" name="locations"
                                                  :disabled="auth()->id() !== auth()->user()->company->user_id" />

                    <flux:error name="form.locations" />
                </flux:field>
            </div>

            <div class="col-span-full md:col-span-3">
                <flux:field>
                    <flux:label>{{ __('Coverage') }}</flux:label>

                    @php
                        $arrayCoverage = $coverages
                            ->filter(fn ($coverage) => isset($coverage->coverageable))
                            ->map(function ($coverage) {
                                return [
                                    'id' => $coverage->id,
                                    'name' => $coverage->getCustomName(),
                                ];
                            })
                    @endphp
                    <x-livewire-combobox-multiple :options="$arrayCoverage" :selected="$form->coverages"
                                                  name="coverages"
                                                  :disabled="auth()->id() !== auth()->user()->company->user_id" />

                    <flux:error name="form.coverages" />
                </flux:field>
            </div>

            <div class="hidden col-span-full md:col-span-3">
                <flux:field>
                    <flux:label>{{ __('Products and Services') }}</flux:label>

                    <x-livewire-combobox-multiple :options="$products" :selected="$form->products" name="products"
                                                  :disabled="auth()->id() !== auth()->user()->company->user_id" />

                    <flux:error name="form.products" />
                </flux:field>
            </div>

            <div class="hidden col-span-full md:col-span-3">
                <flux:field>
                    <flux:label>{{ __('Clients') }}</flux:label>

                    <x-livewire-combobox-multiple :options="$clients" :selected="$form->clients" name="clients"
                                                  :disabled="auth()->id() !== auth()->user()->company->user_id" />

                    <flux:error name="form.clients" />
                </flux:field>
            </div>

            <div class="col-span-full md:col-span-3">
                <flux:field>
                    <flux:label>{{ __('Certifications') }}</flux:label>

                    <x-livewire-combobox-multiple :options="$certifications" :selected="$form->certifications"
                                                  name="certifications"
                                                  :disabled="auth()->id() !== auth()->user()->company->user_id" />

                    <flux:error name="form.certifications" />
                </flux:field>
            </div>

            <div class="col-span-full md:col-span-3">
                <flux:field>
                    <flux:label>{{ __('Payment term accepted') }}</flux:label>

                    <x-livewire-combobox-multiple :options="$payments" :selected="$form->sellerPaymentTerms"
                                                  name="seller_payment_terms"
                                                  :disabled="auth()->id() !== auth()->user()->company->user_id" />

                    <flux:error name="form.sellerPaymentTerms" />
                </flux:field>
            </div>

            <div class="col-span-full md:col-span-3">
                <flux:field>
                    <flux:label>{{ __('Payment Method to Suppliers') }}</flux:label>

                    <x-livewire-combobox-multiple :options="$payments" :selected="$form->buyerPaymentTerms"
                                                  name="buyer_payment_terms"
                                                  :disabled="auth()->id() !== auth()->user()->company->user_id" />

                    <flux:error name="form.buyerPaymentTerms" />
                </flux:field>
            </div>

            <div class="col-span-full md:col-span-3">
                <flux:input wire:model="form.website" :label="__('Website')"
                            :disabled="auth()->id() !== auth()->user()->company->user_id" />
            </div>

            <div class="col-span-3 mt-12">
                <flux:checkbox wire:model="form.multinational" label="Multinational"
                               :disabled="auth()->id() !== auth()->user()->company->user_id" />
            </div>

            <div class="col-span-3">
                <flux:input type="number" max="{{ date('Y') }}" wire:model="form.foundation_year"
                            :label="__('Foundation')"
                            :disabled="auth()->id() !== auth()->user()->company->user_id" />
            </div>

            <div class="col-span-3">
                <flux:select wire:model="form.type_clients" :label="__('Clients Type')" :badge="__('Required')"
                             :disabled="auth()->id() !== auth()->user()->company->user_id">
                    <flux:option value="">- Choose an option -</flux:option>
                    @foreach(['B2B', 'B2C', 'B2B+B2C'] as $type)
                        <flux:option value="{{ $type }}">{{ $type }}</flux:option>
                    @endforeach
                </flux:select>
            </div>

            <div class="col-span-3">
                <flux:input type="number" min="0" wire:model="form.sales"
                            :disabled="auth()->id() !== auth()->user()->company->user_id"
                            :label="__('Last year sales')"/>
            </div>

            <div class="col-span-3">
                <flux:input type="number" min="0" wire:model="form.employees"
                            :disabled="auth()->id() !== auth()->user()->company->user_id"
                            :label="__('Number of employees')"/>
            </div>

            <div class="col-span-3">
                <flux:input wire:model="form.tax_id" :disabled="auth()->id() !== auth()->user()->company->user_id"
                            :label="__('Tax ID')"/>
            </div>

            <div class="col-span-full">
                <flux:input wire:model="form.address" :disabled="auth()->id() !== auth()->user()->company->user_id"
                            :label="__('Company main address')"/>
            </div>

            <div class="col-span-6">
                <flux:input wire:model="form.video_link" :disabled="auth()->id() !== auth()->user()->company->user_id"
                            :label="__('Video Link')"/>
            </div>

            <div class="col-span-6">
                <flux:textarea wire:model="form.differential"
                               :disabled="auth()->id() !== auth()->user()->company->user_id"
                               :label="__('Differential between the company and its competitors')"/>
            </div>

            <div class="col-span-6">
                <flux:textarea wire:model="form.description"
                               :disabled="auth()->id() !== auth()->user()->company->user_id"
                               :label="__('Description')"/>
            </div>
            <div class="col-span-6">
                <flux:field>
                    <flux:label>{{ __('Logo') }}</flux:label>
                    @if ($this->form->logo)
                        @error('form.logo') @else <img src="{{ $this->form->logo->temporaryUrl() }}" alt="logo" class="h-24 mb-4"/> @enderror
                    @elseif(auth()->user()->company->logo)
                        <img src="{{ Storage::disk('s3')->url(auth()->user()->company->logo)  }}" alt="logo" class="h-24 mb-4"/>
                    @endif

                    <flux:input type="file" wire:model="form.logo" :disabled="auth()->id() !== auth()->user()->company->user_id" />

                    <div wire:loading wire:target="form.logo">
                        <x-icons.spinner class="!w-6" />
                    </div>

                    <flux:error name="form.logo" />

                    <flux:description>*{{ __('Accepted formats:') }}&nbsp;jpg, jpeg, png, gif</flux:description>
                </flux:field>
            </div>
            <style>
                .select2-container--default.select2-container--disabled .select2-selection--multiple .select2-selection__choice {
                    padding-left: 5px !important;
                    border-color: black !important;
                }
            </style>
        </x-slot>

        <x-slot name="actions">
            <x-action-message class="mr-3" on="saved">
                {{ __('Company stored successfully!') }}
            </x-action-message>

            <x-button type="submit" wire:loading.attr="disabled">
                {{ __('Save') }}
            </x-button>
        </x-slot>
    </x-form-section>
</div>
