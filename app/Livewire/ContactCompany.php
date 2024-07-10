<?php

namespace App\Livewire;

use App\Livewire\Forms\ContactCompanyForm;
use Livewire\Attributes\On;
use Livewire\Component;

class ContactCompany extends Component
{
    public $showModal = false;
    public ContactCompanyForm $form;
    public $coverages = [];

    public function mount($company, $coverages = []): void
    {
        $this->form->setCompany($company);
        $this->coverages = $coverages;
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
    public function showModal($id = null): void
    {
        if (is_null($id) || $this->form->company->id === $id) {
            $this->showModal = true;
        }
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
