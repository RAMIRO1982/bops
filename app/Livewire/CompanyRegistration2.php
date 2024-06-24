<?php

namespace App\Livewire;

use App\Livewire\Forms\CompanyRegistrationForm2;
use App\Models\Activity;
use App\Models\CompanyRegistrationForm;
use App\Models\Industry;
use App\Models\Segment;
use JetBrains\PhpStorm\NoReturn;
use Livewire\Attributes\On;
use Livewire\Component;

class CompanyRegistration2 extends Component
{
    public CompanyRegistrationForm2 $form2;
    public $showModal;
    public $company;
    public $industries;
    public $segments;
    public $activities;
    public $reminder = false;

    public function mount($reminder = false): void
    {
        $this->company = auth()->user()->company;
        $this->showModal = true;
        $this->form2->setCompany($this->company);
        $this->industries = Industry::orderBy('name')->get();
        $this->segments = Segment::query()->industry($this->form2->industry)->orderBy('name')->get();
        $this->activities = Activity::orderBy('description')->get()->map(function ($activity) {
            return [
                'id' => $activity->id,
                'name' => $activity->description,
            ];
        });
        $this->reminder = $reminder;
    }

    #[On('add-segments')]
    public function addSegments($id): void
    {
        $this->form2->addSegment($id);
    }

    public function updateSegments(): void
    {
        $this->form2->removeSegments();
        $this->segments = Segment::query()->industry($this->form2->industry)->orderBy('name')->get();
        $this->dispatch('update-segments', $this->segments);
    }

    #[On('remove-segments')]
    public function removeSegments(): void
    {
        $this->form2->removeSegments();
    }

    #[On('add-activities')]
    public function addActivities($id): void
    {
        $this->form2->addActivity($id);
    }

    #[On('remove-activities')]
    public function removeActivities(): void
    {
        $this->form2->removeActivities();
    }

    public function storeField(): void
    {
        $this->form2->saveCompany();
    }

    public function save(): void
    {
        $this->form2->saveForm();
        CompanyRegistrationForm::where('company_id', $this->company->id)->where('form', 2)->update(['completed' => true]);
        $this->dispatch('next-registration-form')->component(CompanyRegistrationReminder::class);
    }

    public function render()
    {
        return view('livewire.company-registration-2');
    }
}
