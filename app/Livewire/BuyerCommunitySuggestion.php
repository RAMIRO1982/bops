<?php

namespace App\Livewire;

use App\Livewire\Forms\BuyerSuggestionForm;
use App\Models\Company;
use App\Models\SupplierRequest;
use Flux\Flux;
use Livewire\Attributes\On;
use Livewire\Component;

class BuyerCommunitySuggestion extends Component
{
    public $showModal = false;

    public $showConfirmationModal = false;

    public $confirmedCompany = null;

    public $companies = [];

    public BuyerSuggestionForm $form;

    public $supplierRequest;

    public function mount(): void
    {
        $this->companies = Company::select(['id', 'name'])
            ->orderBy('name')
            ->get();
    }

    #[On('open-supplier-suggestion-modal')]
    public function openModal($id): void
    {
        $this->dispatch('clear-selected-company');
        $this->form->reset();
        $this->supplierRequest = SupplierRequest::find($id);
        $this->form->supplierRequestId = $id;
        $this->showModal = true;
        $this->dispatch('hide-loading');
    }

    #[On('open-company-confirmation-modal')]
    public function openCompanyConfirmationModal($id): void
    {
        $this->setConfirmedCompany($id);

        if (isset($this->confirmedCompany)) {
            if (isset($this->confirmedCompany->description)) {
                $this->showConfirmationModal = true;
            } else {
                $this->confirmCompany();
            }
        } else {
            $this->form->company_id = null;
            $this->form->company_name = $id;
        }
    }

    public function confirmCompany(): void
    {
        $this->showConfirmationModal = false;
        $this->form->company_id = $this->confirmedCompany->id;
        $this->form->company_name = $this->confirmedCompany->name;
        $this->form->website = $this->confirmedCompany->website;
        $this->dispatch('select-company', $this->confirmedCompany->id);
    }

    #[On('remove-confirm-company')]
    public function removeConfirmCompany(): void
    {
        $this->confirmedCompany = null;
        $this->form->reset(['company_id', 'company_name', 'phone', 'email', 'website', 'description']);
    }

    public function save(): void
    {
        $this->form->save();
        $this->showModal = false;
        $this->rateSuggestedCompany();
    }

    public function render()
    {
        return view('livewire.buyer-community-suggestion');
    }

    private function rateSuggestedCompany(): void
    {
        if ($this->form->known == 'supplier' && ! auth()->user()->leftReview($this->form->company_id)) {
            $this->dispatch('rate-suggested-company', $this->form->company_id);
        } else {
            Flux::toast(
                variant: 'success',
                heading: __('Suggestion sent'),
                text: __('Your suggestion has been sent successfully.'),
            );
        }
    }

    private function setConfirmedCompany($id): void
    {
        $this->confirmedCompany = Company::find($id);
        if (! isset($this->confirmedCompany)) {
            $this->confirmedCompany = Company::where('name', $id)->first();
        }
    }
}
