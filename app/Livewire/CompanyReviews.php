<?php

namespace App\Livewire;

use App\Models\Company;
use App\Models\Review;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class CompanyReviews extends Component
{
    use WithPagination;

    public $companyId = null;

    public bool $showModal = false;

    public $perPage = 4;

    #[On('show-reviews')]
    public function showReviews($companyId): void
    {
        $this->companyId = $companyId;
        $this->showModal = true;
        $this->perPage = 4;
        $this->dispatch('hide-loading');
    }

    #[On('close-company-reviews-modal')]
    public function closeModal(): void
    {
        $this->showModal = false;
    }

    public function render()
    {
        $company = null;
        $reviews = [];
        if ($this->showModal) {
            $company = Company::find($this->companyId);
            $reviews = Review::with(['user' => ['company', 'department', 'position']])
                ->where('company_id', $this->companyId)
                ->orderBy('created_at', 'desc')
                ->cursorPaginate($this->perPage);
        }

        return view('livewire.company-reviews', [
            'reviews' => $reviews,
            'company' => $company,
        ]);
    }

    public function loadMore(): void
    {
        $this->perPage += 4;
    }
}
