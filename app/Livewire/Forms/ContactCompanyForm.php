<?php

namespace App\Livewire\Forms;

use App\Models\Chat;
use App\Models\ChatMessage;
use App\Models\Coverage;
use App\Models\SupplierRequest;
use App\Models\User;
use Livewire\Attributes\Validate;
use Livewire\Form;

class ContactCompanyForm extends Form
{
    public $company;

    #[Validate('required')]
    public $required_product = '';

    #[Validate('required')]
    public $coverages = [];

    #[Validate('required|email')]
    public $purchase_email;

    public $request_type;

    public function setCompany($company): void
    {
        $this->company = $company;
    }

    public function save(): void
    {
        $this->validate();
        $seller = $this->company->sellers()->first();
        if(!isset($seller)) {
            $seller = User::where('email', 'contactoproveedor@bops.com.co')->first();
        }

        ChatMessage::create([
            'user_id' => auth()->id(),
            'chat_id' => $this->getChat($seller)->id,
            'message' => $this->getChatMessage(),
        ]);

        $this->reset(['required_product', 'request_type']);

        redirect(route('chat.open', $seller->id));
    }

    public function getChat(User $seller): Chat
    {
        $chat = Chat::whereHas('users', function ($query) {
            $query->where('user_id', auth()->id());
        })->whereHas('users', function ($query) use ($seller) {
            $query->where('user_id', $seller->id);
        })->first();

        if (! $chat) {
            $chat = Chat::create();
            $chat->users()->attach([auth()->id(), $seller->id]);
        }

        return $chat;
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
