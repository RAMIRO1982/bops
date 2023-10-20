<?php

namespace App\Livewire;

use App\Models\Rating;
use Livewire\Attributes\On;
use Livewire\Component;

class CompanyRating extends Component
{
    public $company;

    public function mount($company): void
    {
        $this->company = $company;
    }

    public function rate($userId, $rating): void
    {
        if (\Auth::check()) {
            Rating::updateOrCreate(
                [
                    'company_id' => $this->company->id,
                    'user_id' => $userId,
                ],
                [
                    'rating' => $rating,
                ]
            );
        }
    }

    public function render()
    {
        $userRating = \Auth::check() ? \Auth::user()->getCompanyRating($this->company) : null;
        $stars = $userRating ?? $this->company->getRating();
        $starColor = isset($userRating) ? '#2684FC' : '#FFA41C';
        $starBorderColor = isset($userRating) ? 'blue' : '#E5944D';

        return view('livewire.company-rating', compact('userRating', 'stars', 'starColor', 'starBorderColor'));
    }

}
