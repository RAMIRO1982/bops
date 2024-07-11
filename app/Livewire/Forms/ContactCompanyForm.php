<?php

namespace App\Livewire\Forms;

use App\Models\Chat;
use App\Models\ChatMessage;
use App\Models\Company;
use App\Models\Coverage;
use App\Models\SupplierRequest;
use Livewire\Attributes\Validate;
use Livewire\Form;

class ContactCompanyForm extends Form
{
    #[Validate('required')]
    public $required_product = '';

    #[Validate('required')]
    public $coverages = [];

    #[Validate('required|email')]
    public $purchase_email = '';

    public $company;
    public $request_type = '';

    public function setCompany($id): void
    {
        $this->company = Company::find($id);;
    }

    public function save(): void
    {
        $this->validate();
        $seller = Chat::getSeller($this->company);

        ChatMessage::create([
            'user_id' => auth()->id(),
            'chat_id' => Chat::getInstance($seller)->id,
            'message' => $this->getChatMessage(),
        ]);

        auth()->user()->company->contactedCompanies()->attach($this->company, ['contacted_at' => now()]);

        $this->reset(['required_product', 'request_type']);

        redirect(route('chat.open', $seller->id));
    }

    public function getChatMessage(): string
    {
        $message = auth()->user()->name;

        if(isset(auth()->user()->position)) {
            $message .= ' | ' . auth()->user()->position->name;
        }
        if(isset(auth()->user()->department)) {
            $message .= ' | ' . auth()->user()->department->name;
        }
        if(isset(auth()->user()->company)) {
            $message .= ' | ' . auth()->user()->company->name.', ';
        }

        $message .= __('is requiring'). ' ' . $this->required_product . ', ';
        $message .= __('in'). ' '. implode(', ', $this->getCoveragesNames()) . ', ';

        if(!empty($this->request_type) && isset(SupplierRequest::REQUEST_TYPE[$this->request_type])) {
            $message .= __('is a request for').' '.strtolower(__(\App\Models\SupplierRequest::REQUEST_TYPE[$this->request_type])). ', ';
        }

        $message .= __('please contact me by replying to this message'). ' ';
        if(!empty($this->purchase_email)) {
            $message .= __('or by email at'). ' '. $this->purchase_email;
        }

        return $message;
    }

    public function getCoveragesNames(): array
    {
        return collect($this->coverages)
            ->map(function ($coverage) {
                return Coverage::find($coverage)->getCustomName();
            })
            ->toArray();
    }

    public function addCoverage($id): void
    {
        $this->coverages[] = $id;
    }

    public function removeCoverages(): void
    {
        $this->coverages = [];
    }
}
