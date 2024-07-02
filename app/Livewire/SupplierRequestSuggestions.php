<?php

namespace App\Livewire;

use App\Models\Chat;
use App\Models\ChatMessage;
use App\Models\RequestSuggestion;
use App\Models\SupplierRequest;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class SupplierRequestSuggestions extends Component
{
    use WithPagination, WithoutUrlPagination;

    public $supplierRequest;
    public $showModal = false;
    public $suggestionCount = 0;

    public function mount($supplierRequest): void
    {
        $this->suggestionCount = $supplierRequest->suggestions_count;

        if(!is_null(request('request_suggestion_id'))) {
            $this->showModal = true;
        }
    }
    public function render()
    {
        $suggestions = [];
        $this->supplierRequest->load('coverages.coverageable');

        if($this->showModal) {
            $suggestions = RequestSuggestion::with(
                ['user' => ['company', 'department', 'position', 'need'], 'company'])
                ->where('supplier_request_id', $this->supplierRequest->id)
                ->when(request('request_suggestion_id'), function($query) {
                    return $query->orderByRaw("id = ".request('request_suggestion_id')." DESC");
                })
                ->simplePaginate(1, pageName: 'suggestion-page');
        }

        return view('livewire.supplier-request-suggestions', [
            'suggestions' => $suggestions,
        ]);
    }

    public function openModal(): void
    {
        $this->showModal = true;
    }

    public function hideModal($refresh = false): void
    {
        $this->showModal = false;
        if($refresh) {
            $this->redirect(route('supplier-requests.index'));
        }
    }

    public function askForHelp(): void
    {
        $this->supplierRequest->update(['sos' => 1]);
    }

    public function contactSupplier(RequestSuggestion $requestSuggestion): void
    {
        $requestSuggestion->update(['contact_supplier' => 1]);
        $seller = Chat::getSeller($requestSuggestion->company);

        ChatMessage::create([
            'user_id' => auth()->id(),
            'chat_id' => Chat::getInstance($seller)->id,
            'message' => $this->getContactSupplierMessage(),
        ]);

        auth()->user()->company->contactedCompanies()->attach($requestSuggestion->company, ['contacted_at' => now()]);

        redirect(route('chat.open', $seller->id));
    }

    public function getContactSupplierMessage(): string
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

        $message .= __('is requiring'). ' ' . $this->supplierRequest->required_product . ', ';

        $message .= __('in'). ' '. implode(', ', $this->supplierRequest->coverages->map(fn ($coverage) => $coverage->getCustomName())->toArray()) . ', ';

        if(!empty($this->supplierRequest->request_type) && isset(SupplierRequest::REQUEST_TYPE[$this->supplierRequest->request_type])) {
            $message .= __('is a request for').' '.strtolower(__(\App\Models\SupplierRequest::REQUEST_TYPE[$this->supplierRequest->request_type])). ', ';
        }

        $message .= __('please contact me by replying to this message'). ' ';
        if(!empty($this->supplierRequest->purchase_email)) {
            $message .= __('or by email at'). ' '. $this->supplierRequest->purchase_email;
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
        $message = __('Hello, I\'m'). ' '. auth()->user()->name;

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
