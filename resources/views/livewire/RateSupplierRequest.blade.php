<?php

use App\Livewire\Forms\RateCompanyForm;
use App\Models\Company;
use App\Models\SupplierRequest;
use Illuminate\Support\Collection;
use Livewire\Volt\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;

new class extends Component {

    public RateCompanyForm $form;

    public int $recommended_supplier = 1;

    #[Validate('required')]
    public $company_id = '';

    public SupplierRequest $supplierRequest;
    public array|Collection $companies = [];
    public bool $showConfirmationModal = false;
    public array $elementsToRate = [
        'product_service_rating' => 'Product/service compliance with requirements',
        'punctuality' => 'On-time delivery',
        'communication' => 'Clear communication',
        'value_for_money' => 'Value for money',
        'customer_support' => 'Customer support',
    ];

    public function mount(): void
    {
        $this->authorize('rate', $this->supplierRequest);
        $this->form->product_service_description = $this->supplierRequest->required_product;
        $this->companies = Company::select(['id', 'name'])
            ->orderBy('name')
            ->get();
        $this->dispatch('hide-loading');
    }

    #[On('open-company-confirmation-modal')]
    public function openCompanyConfirmationModal($id): void
    {
        $this->company_id = $id;
        $this->updated('company_id');
    }

    #[On('remove-confirm-company')]
    public function removeConfirmCompany(): void
    {
        $this->confirmedCompany = null;
        $this->form->reset(['company']);
        $this->reset(['company_id']);
    }

    public function updated($property)
    {

        if($property === 'company_id') {
            if ($this->recommended_supplier === 1) {
                $this->form->company = Company::find($this->company_id);
            }

            if ($this->recommended_supplier === 0 && is_numeric($this->company_id) && Company::exists($this->company_id)) {
                $this->form->company = Company::find($this->company_id);
                if (isset($this->form->company->description) && !empty($this->form->company->description)) {
                    $this->showConfirmationModal = true;
                }
            }
        }
    }
    public function save(): void
    {
        $this->validate();

        if ($this->recommended_supplier === 0 && !is_numeric($this->company_id) || Company::find($this->company_id) === null) {
            $this->form->company = Company::create([
                'name' => $this->company_id,
                'suggested' => true,
            ]);

            $this->company_id = $this->form->company->id;
        }

        $this->form->save();

        $this->supplierRequest->update(['rated' => true]);
    }
}
?>
<div class="bg-gray-50 px-5 py-2 rounded-xl">

    @if(isset($this->supplierRequest) && !$this->supplierRequest->rated)
        <div x-data="{ recommendedSupplier: true }" x-cloak>
            <div>
                <flux:radio.group wire:model.live.fill="recommended_supplier" variant="cards" class="max-sm:flex-col"
                                  :label="__('Did the recommended companies serve you?')">
                    <flux:radio value="1" icon="hand-thumb-up" :label="__('Yes')"
                                x-on:click="recommendedSupplier = true"
                                :description="__('I contacted a recommended supplier')"/>
                    <flux:radio value="0" icon="hand-thumb-down" :label="__('No')"
                                x-on:click="recommendedSupplier = false"
                                :description="__('I contacted another company')"/>
                </flux:radio.group>
            </div>

            <div class="flex flex-row space-x-6 divide-x mt-10">
                <div class=" items-start w-full">
                    <div x-show="recommendedSupplier">
                        <flux:select wire:model="company_id" :label="__('Select the supplier you have chosen')"
                                     :placeholder="__('Select to rate')">
                            @foreach($this->supplierRequest->suggestions as $suggestion)
                                <flux:option
                                    value="{{ $suggestion->company->id }}">{{ $suggestion->company->name }}</flux:option>
                            @endforeach
                        </flux:select>
                    </div>

                    <div x-show="!recommendedSupplier">
                        <flux:field>
                            <flux:label>{{ '🙌 ' . __('Help other buyers') }}</flux:label>

                            <x-supplier_suggestion.company-dropdown :options="$companies"/>

                            <x-supplier_suggestion.company_confirmation_modal :confirmedCompany="$this->form->company"/>

                            <flux:description>* {{ __('Enter the supplier you have chosen') }}</flux:description>
                            <flux:error name="company_id"/>
                        </flux:field>
                    </div>
                </div>

                <div class="flex flex-col items-end justify-end space-y-4 w-full pl-6">
                    @foreach($elementsToRate as $formName => $heading)
                        <div class="flex flex-row items-center justify-between w-96 space-x-4">
                            <flux:heading>{{ __($heading) }}</flux:heading>
                            <div class="flex flex-row items-center" x-data="{ {{ $formName }}: 0 }">
                                <flux:subheading class="mr-1 font-bold" x-text="{{ $formName }}"></flux:subheading>
                                @for($rating = 0; $rating < 5; $rating++)
                                    @php
                                        $starColor = ($form->$formName - $rating) >= 1 ? '#f7da47' : 'none';
                                        $checked = ($form->$formName - $rating) >= 1 ? 'true' : 'false';
                                    @endphp
                                    <span x-data x-on:click="{{ $formName }} = {{ $rating + 1 }}">
                                    <input wire:model.live="form.{{ $formName }}" type="radio"
                                           x-ref="ratingInput" name="{{ $formName }}" class="hidden"
                                           value="{{ $rating + 1 }}"/>
                                    <x-full-star :$starColor :$rating :$checked :userRating="false" :active="true"
                                                 starBorderColor='#938d13' @click="$refs.ratingInput.click()"
                                                 class="cursor-pointer"/>
                                </span>
                                @endfor
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="mt-4">
                <flux:textarea wire:model="form.comments" :label="__('Enter a review of the company')" rows="2"/>
            </div>

            <div class="mt-4">
                <x-button wire:click="save" wire:loading.attr="disabled">{{ __('Rate') }}</x-button>
            </div>
        </div>
    @elseif(isset($supplierRequest) && $supplierRequest->rated)
            <flux:card class="space-y-6 !bg-green-100 border !border-green-400">
                <div>
                    <flux:heading size="lg">{{ __('Supplier request rated') }}</flux:heading>
                    <flux:subheading class="!text-green-700">{{ __('This supplier request has been successfully rated!') }}</flux:subheading>
                </div>
            </flux:card>
        @else
    @endif
</div>
