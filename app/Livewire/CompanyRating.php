<?php

namespace App\Livewire;

use Livewire\Attributes\On;
use Livewire\Component;

class CompanyRating extends Component
{
    public $company = null;

    public $static = false;

    public $widget = 'small';

    public $type = 'general';

    public $review = true;

    public $user = null;

    public $showUserRating = false;

    protected $listeners = ['refreshCompanyReview' => '$refresh'];

    public function mount($static = false, $widget = 'small', $type = 'general', $review = true, $user = null, $showUserRating = false): void
    {
        $this->static = $static;
        $this->widget = $widget;
        $this->type = $type;
        $this->review = $review;
        $this->user = $user;
        $this->showUserRating = $showUserRating;
    }

    #[On('refresh-rating')]
    public function refreshRating($companyId): void
    {
        if ($this->company->id == $companyId) {
            $this->dispatch('refreshCompanyReview')->self();
        }
    }

    public function placeholder(): string
    {
        return view('livewire.placeholders.skeleton_company_rating');
    }

    public function render()
    {
        $companyRating = 0;
        $userRating = null;

        if (isset($this->company)) {
            if (isset($this->user)) {
                $companyRating = $this->user->getRating($this->company->id);
            } else {
                $companyRating = $this->company->getRating($this->type);
            }
        }

        if ($this->showUserRating && auth()->check()) {
            $userRating = auth()->user()->getRating($this->company->id, $this->type);
        }

        $stars = $userRating ?? $companyRating;

        return view('livewire.company-rating', compact('stars', 'companyRating', 'userRating'));
    }
}
