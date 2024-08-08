<?php

namespace App\Livewire;

use App\Models\Chat;
use App\Models\ChatMessage;
use App\Models\Company;
use App\Models\RequestSuggestion;
use App\Models\SupplierRequest;
use App\Models\User;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class SupplierRequestSuggestions extends Component
{
    use WithPagination, WithoutUrlPagination;

    public $supplierRequest = null;
    public $showModal = false;

    public function render()
    {
        if(!is_null(request('request_suggestion_id'))) {
            $this->showModal = true;
        }

        $suggestions = [];

        if(!is_null(request('request_suggestion_id')) || isset($this->supplierRequest)) {
            $suggestions = RequestSuggestion::with(
                ['user' => ['company', 'department', 'position', 'need'], 'company'])
                ->when($this->supplierRequest, function($query) {
                    return $query->where('supplier_request_id', $this->supplierRequest->id);
                })
                ->when(request('request_suggestion_id'), function($query) {
                    return $query->orderByRaw("id = ".request('request_suggestion_id')." DESC");
                })
                ->simplePaginate(1, pageName: 'suggestion-page');

            $this->supplierRequest = $this->supplierRequest ?? $suggestions->first()->supplierRequest;
        }

        return view('livewire.supplier-request-suggestions', [
            'suggestions' => $suggestions,
        ]);
    }

    #[On('show-supplier-suggestions-modal')]
    public function openModal($id): void
    {
        $this->resetPage('suggestion-page');
        $this->supplierRequest = SupplierRequest::with('coverages.coverageable')->find($id);
        $this->showModal = true;
        $this->dispatch('hide-loading');
    }

    public function askForHelp(): void
    {
        $this->supplierRequest->update(['sos' => 1]);
    }

    public function contactSupplier(RequestSuggestion $requestSuggestion): void
    {
        $requestSuggestion->update(['contact_supplier' => 1]);
        $company = $requestSuggestion->company;
        $seller = Chat::getSeller($company);
        $message = $this->getContactSupplierMessage($seller, $company);

        ChatMessage::create([
            'user_id' => auth()->id(),
            'chat_id' => Chat::getInstance($seller)->id,
            'message' => $message,
        ]);

        auth()->user()->company->contactedCompanies()->attach($requestSuggestion->company, ['contacted_at' => now()]);

        redirect(route('chat.open', $seller->id));
    }

    public function getContactSupplierMessage(User $seller, Company $company): string
    {
        $message = auth()->user()->full_name;

        if(isset(auth()->user()->position)) {
            $message .= ' | ' . auth()->user()->position->name;
        }
        if(isset(auth()->user()->department)) {
            $message .= ' | ' . auth()->user()->department->name;
        }
        if(isset(auth()->user()->company)) {
            $message .= ' | ' . auth()->user()->company->name.', ';
        }

        $message .= __('is requiring'). ' ' . $this->supplierRequest->required_product . ', ';

        $message .= __('in'). ' '. implode(', ', $this->supplierRequest->coverages->map(fn ($coverage) => $coverage->getCustomName())->toArray()) . ', ';

        if(!empty($this->supplierRequest->request_type) && isset(SupplierRequest::REQUEST_TYPE[$this->supplierRequest->request_type])) {
            $message .= __('is a request for').' '.strtolower(__(\App\Models\SupplierRequest::REQUEST_TYPE[$this->supplierRequest->request_type])). ', ';
        }

        $message .= __('please contact me by replying to this message'). ' ';
        if(!empty($this->supplierRequest->purchase_email)) {
            $message .= __('or by email at'). ' '. $this->supplierRequest->purchase_email;
        }

        if($seller->email === 'contactoproveedor@bops.com.co') {
            $message .= ', ' . __('message to supplier') . ' ' . $company->name;
        }

        return $message;
    }

    public function contactRecommender(RequestSuggestion $requestSuggestion): void
    {
        $seller = $requestSuggestion->user;

        ChatMessage::create([
            'user_id' => auth()->id(),
            'chat_id' => Chat::getInstance($seller)->id,
            'message' => $this->getContactRecommenderMessage(),
        ]);

        auth()->user()->company->contactedCompanies()->attach($seller->company, ['contacted_at' => now()]);

        redirect(route('chat.open', $seller->id));
    }

    public function getContactRecommenderMessage(): string
    {
        $message = __('Hello, I\'m'). ' '. auth()->user()->full_name;

        if(isset(auth()->user()->position)) {
            $message .= ' | ' . auth()->user()->position->name;
        }
        if(isset(auth()->user()->department)) {
            $message .= ' | ' . auth()->user()->department->name;
        }
        if(isset(auth()->user()->company)) {
            $message .= ' | ' . auth()->user()->company->name.'. ';
        }

        $message .= __('Thank you for supporting me in my search for suppliers. I would like to consult you..');

        return $message;
    }
}
