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

            $this->coverages = Coverage::getAllSortedForFilter()
                ->filter(fn ($coverage) => isset($coverage->coverageable))
                ->map(function ($coverage) {
                    return [
                        'id' => $coverage->id,
                        'name' => $coverage->getCustomName(),
                    ];
                });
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
