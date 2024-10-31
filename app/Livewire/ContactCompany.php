<?php

namespace App\Livewire;

use App\Livewire\Forms\ContactCompanyForm;
use Livewire\Attributes\On;
use Livewire\Component;

class ContactCompany extends Component
{
    public $showModal = false;

    public ContactCompanyForm $form;

    public $arrayCoverages;

    public function mount($coverages): void
    {
        $this->arrayCoverages = $coverages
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
    public function showModal($id): void
    {
        $this->form->reset();
        $this->form->setCompany($id);
        $this->showModal = true;
        $this->dispatch('hide-loading');
    }

    public function render()
    {
        return view('livewire.contact-company');
    }
}
