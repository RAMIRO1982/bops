<?php

namespace App\Livewire;

use App\Livewire\Forms\SupplierSuggestionForm;
use Livewire\Attributes\On;
use Livewire\Component;

class SupplierHomeSuggestion extends Component
{
    public $supplierRequest;
    public $showModal = false;
    public $sentApplication = false;
    public SupplierSuggestionForm $form;

    public function mount(): void
    {
        $this->form->setSupplierRequest($this->supplierRequest);
    }

    public function save(): void
    {
        $this->form->save();

        if(empty($this->supplierRequest->purchase_email)) {
            $this->showModal = false;
            $this->dispatch('notify', content: __('Your application was sent successfully.'), type: 'success');
        } else {
            $this->sentApplication = true;
        }
    }

    #[On('show-supplier-request-modal')]
    public function openModal(): void
    {
        $this->showModal = true;
    }

    #[On('hide-supplier-suggestion-modal')]
    public function hideModal(): void
    {
        $this->showModal = false;
    }

    public function render()
    {
        return view('livewire.supplier-home-suggestion');
    }
}
