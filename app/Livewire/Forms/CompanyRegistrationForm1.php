<?php

namespace App\Livewire\Forms;

use App\Models\Company;
use App\Rules\RequiredForBuyerRule;
use Illuminate\Validation\Rule;
use Livewire\Form;

class CompanyRegistrationForm1 extends Form
{
    public Company $company;
    public $purchasing_segments;
    public $sales_email;
    public $position_id;
    public $whatsapp;
    public $phone;
    public $department_id;

    public function rules(): array
    {
        return [
            'sales_email' => Rule::when(auth()->user()->need->type === 'seller', ['required', 'email']),
            'whatsapp' => Rule::when(auth()->user()->need->type === 'seller', ['required']),
            'purchasing_segments' => new RequiredForBuyerRule(),
        ];
    }

    public function setCompany(Company $company): void
    {
        $this->company = $company;
        $this->sales_email = auth()->user()->sales_email;
        $this->position_id = auth()->user()->position_id;
        $this->whatsapp = auth()->user()->whatsapp;
        $this->phone = auth()->user()->phone;
        $this->purchasing_segments = auth()->user()->purchasingSegments->pluck('id')->toArray();
        $this->department_id = auth()->user()->department_id;
    }

    public function saveCompany(): void
    {
        auth()->user()->update([
            'sales_email' => $this->sales_email,
            'position_id' => $this->position_id,
            'whatsapp' => $this->whatsapp,
            'phone' => $this->phone,
            'department_id' => $this->department_id,
        ]);

        foreach ($this->purchasing_segments as $segmentId) {
            if (!auth()->user()->purchasingSegments()->where('segment_id', $segmentId)->exists()) {
                auth()->user()->purchasingSegments()->attach($segmentId);
            }
        }
    }

    public function saveForm(): void
    {
        $this->validate();
        $this->saveCompany();
    }

    public function addPurchasingSegment($id): void
    {
        if (!auth()->user()->purchasingSegments()->where('segment_id', $id)->exists()) {
            auth()->user()->purchasingSegments()->attach($id);
            $this->purchasing_segments = auth()->user()->purchasingSegments()->pluck('segment_id')->toArray();
        }
    }

    public function removePurchasingSegments(): void
    {
        $this->purchasing_segments = [];
        auth()->user()->purchasingSegments()->detach();
    }
}
