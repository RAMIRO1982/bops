<?php

namespace App\Livewire;

use App\Livewire\Forms\CompanyRegistrationForm1;
use App\Models\Activity;
use App\Models\CompanyRegistrationForm;
use App\Models\Department;
use App\Models\Industry;
use App\Models\Position;
use App\Models\Segment;
use Livewire\Attributes\On;
use Livewire\Component;

class CompanyRegistration1 extends Component
{
    public CompanyRegistrationForm1 $form1;
    public $showModal;
    public $company;
    public $purchasingSegments;
    public $positions;
    public $departments;
    public $reminder = false;

    public function mount($reminder = false): void
    {
        $this->showModal = true;
        $this->company = auth()->user()->company;
        $this->form1->setCompany($this->company);
        $this->purchasingSegments = Segment::orderBy('name')->get();
        $this->positions = Position::orderBy('name')->get();
        $this->departments = Department::orderBy('name')->get();
        $this->reminder = $reminder;
    }

    #[On('add-purchasing-segments')]
    public function addPurchasingSegments($id): void
    {
        $this->form1->addPurchasingSegment($id);
    }

    #[On('remove-purchasing-segments')]
    public function removePurchasingSegments(): void
    {
        $this->form1->removePurchasingSegments();
    }

    public function storeField(): void
    {
        $this->form1->saveCompany();
    }

    public function save(): void
    {
        $this->form1->saveForm();
        auth()->user()->update(['completed_registration_form' => true]);
        $this->dispatch('next-registration-form')->component(CompanyRegistrationReminder::class);
    }

    public function render()
    {
        return view('livewire.company-registration-1');
    }
}
