<?php

namespace App\Livewire;

use App\Livewire\Forms\CompanyRegistrationForm5;
use App\Models\Certification;
use App\Models\CompanyRegistrationForm;
use App\Models\Payment;
use Livewire\Attributes\On;
use Livewire\Component;

class CompanyRegistration5 extends Component
{
    public CompanyRegistrationForm5 $form5;

    public $showModal;

    public $company;

    public $certifications;

    public $payments;

    public $reminder = false;

    public function mount($reminder = false): void
    {
        $this->company = auth()->user()->company;
        $this->showModal = true;
        $this->form5->setCompany($this->company);
        $this->certifications = Certification::where('verified', true)->orderBy('name')->get();
        $this->payments = Payment::all()
            ->map(function ($payment) {
                return [
                    'id' => $payment->id,
                    'name' => $payment->detail,
                ];
            });
        $this->reminder = $reminder;
    }

    public function storeField(): void
    {
        $this->form5->saveCompany();
    }

    public function save(): void
    {
        $this->form5->saveForm();
        CompanyRegistrationForm::where('company_id', $this->company->id)->where('form', 5)->update(['completed' => true]);
        $this->dispatch('next-registration-form')->component(CompanyRegistrationReminder::class);
    }

    #[On('add-certifications')]
    public function addCertifications($id): void
    {
        if (! is_numeric($id)) {

            $newCertifification = Certification::create(['name' => $id]);

            $id = $newCertifification->id;
            $this->certifications = Certification::all();

            $this->dispatch('new-certifications', $newCertifification->toJson());
        }

        $this->form5->addCertification($id);
    }

    #[On('remove-certifications')]
    public function removeCertifications(): void
    {
        $this->form5->removeCertifications();
    }

    #[On('add-buyer_payment_terms')]
    public function addBuyerPaymentTerm($id): void
    {
        $this->form5->addBuyerPaymentTerm($id);
    }

    #[On('remove-buyer_payment_terms')]
    public function removeBuyerPaymentTerms(): void
    {
        $this->form5->removeBuyerPaymentTerms();
    }

    #[On('add-seller_payment_terms')]
    public function addSellerPaymentTerm($id): void
    {
        $this->form5->addSellerPaymentTerm($id);
    }

    #[On('remove-seller_payment_terms')]
    public function removeSellerPaymentTerms(): void
    {
        $this->form5->removeSellerPaymentTerms();
    }

    public function render()
    {
        return view('livewire.company-registration-5');
    }
}
