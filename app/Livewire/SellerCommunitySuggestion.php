<?php

namespace App\Livewire;

use App\Livewire\Forms\SupplierSuggestionForm;
use Livewire\Attributes\On;
use Livewire\Component;

class SellerCommunitySuggestion extends Component
{
    public $supplierRequest;
    public $showModal = false;

    public SupplierSuggestionForm $form;

    public function mount(): void
    {
        $this->form->setSupplierRequest($this->supplierRequest);
    }

    public function save(): void
    {
        $this->form->save();
        $this->showModal = false;
        $this->dispatch('notify', content: __('Your application was sent successfully.'), type: 'success');
    }

    #[On('show-supplier-request-modal')]
    public function openModal(): void
    {
        $this->render();
        $this->showModal = true;
    }

    #[On('hide-supplier-suggestion-modal')]
    public function hideModal(): void
    {
        $this->showModal = false;
    }

    public function render()
    {
        return view('livewire.seller-community-suggestion');
    }
}
