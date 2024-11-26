<?php

use App\Models\SupplierRequest;
use Livewire\Volt\Component;

new class extends Component {

    public SupplierRequest $supplierRequest;

    public function askForHelp(): void
    {
        $this->supplierRequest->update(['sos' => 1]);
    }
} ?>

<div>
    @if(!$supplierRequest->sos)
        <flux:card class="shadow-lg">
            <div class="flex flex-col md:flex-row justify-center items-center md:space-x-10">
                <flux:icon.question-mark-circle class="size-10 text-slate-600"/>
                <div class="flex flex-col justify-center items-center">
                    <flux:heading size="lg">{{ __('Still can\'t find the provider you need?') }}</flux:heading>
                    <flux:subheading>{{ __('Send your request to our advisors to receive extra help') }}</flux:subheading>
                </div>
                <x-button type="button" wire:click="askForHelp" class="mt-4 md:mt-0">{{ __('Click here') }}</x-button>
            </div>
        </flux:card>
    @else
        <flux:card class="shadow-lg">
            <div class="flex flex-row justify-center items-center space-x-5">
                <flux:icon.shield-check class="size-10 text-green-600"/>
                <flux:heading size="lg">{{ __('One of our advisors will contact you shortly to provide you with support') }}</flux:heading>
            </div>
        </flux:card>
    @endif
</div>
