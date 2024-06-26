<?php

namespace App\Livewire;

use App\Livewire\Forms\ContactCompanyForm;
use App\Models\Coverage;
use Livewire\Attributes\On;
use Livewire\Component;

class ContactCompany extends Component
{
    public $showModal = false;
    public $coverages = [];
    public ContactCompanyForm $form;

    public function mount($company): void
    {
        $this->form->setCompany($company);
        $this->form->purchase_email = auth()->user()->email;

        $this->coverages = Coverage::getAllSortedForFilter()
            ->filter(fn ($coverage) => isset($coverage->coverageable))
            ->map(function ($coverage) {
                return [
                    'id' => $coverage->id,
                    'name' => $coverage->getCustomName(),
                ];
            });
    }

    #[On('add-coverages')]
    public function addCoverages($id): void
    {
        $this->form->addCoverage($id);
    }

    #[On('remove-coverages')]
    public function removeCoverages(): void
    {
        $this->form->removeCoverages();
    }

    public function save(): void
    {
        $this->form->save();
        $this->showModal = false;
    }

    #[On('show-contact-company')]
    public function showModal(): void
    {
        $this->showModal = true;
    }

    #[On('hide-contact-company')]
    public function hideModal(): void
    {
        $this->showModal = false;
    }

    public function render()
    {
        return view('livewire.contact-company');
    }
}
