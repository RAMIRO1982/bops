<?php

namespace App\Livewire;

use App\Livewire\Forms\CompanyRegistrationForm6;
use App\Models\Certification;
use App\Models\Payment;
use Livewire\Attributes\On;
use Livewire\Component;

class CompanyRegistration6 extends Component
{
    public CompanyRegistrationform6 $form6;
    public $showModal = false;
    public $company;
    public $certifications;
    public $payments;

    public function mount(): void
    {
        $this->company = auth()->user()->company;
        $this->showModal = $this->company->showRegistrationForm(6);
        $this->form6->setCompany($this->company);
        $this->certifications = Certification::all();
        $this->payments = Payment::all()
            ->map(function ($payment) {
                return [
                    'id' => $payment->id,
                    'name' => $payment->detail,
                ];
            });
    }

    public function storeField(): void
    {
        $this->form6->saveCompany();
    }

    public function save(): void
    {
        $this->form6->saveForm();
        $this->dispatch('next-registration-form')->component(CompanyRegistrationReminder::class);
    }

    #[On('add-certifications')]
    public function addCertifications($id): void
    {
        $this->form6->addCertification($id);
    }

    #[On('remove-certifications')]
    public function removeCertifications(): void
    {
        $this->form6->removeCertifications();
    }

    #[On('add-payments')]
    public function addPayments($id): void
    {
        $this->form6->addPayment($id);
    }

    #[On('remove-payments')]
    public function removePayments(): void
    {
        $this->form6->removePayments();
    }

    public function render()
    {
        return view('livewire.company-registration-6');
    }
}
