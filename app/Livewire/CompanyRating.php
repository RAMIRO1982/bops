<?php

namespace App\Livewire;

use App\Models\Rating;
use App\Models\User;
use Livewire\Attributes\On;
use Livewire\Component;

class CompanyRating extends Component
{
    public $company;

    public function mount($company): void
    {
        $this->company = $company;
    }

    public function rate($rating): void
    {
        Rating::updateOrInsert(
            ['company_id' => $this->company->id, 'user_id' => auth()->id()],
            ['rating' => $rating]
        );
    }

    public function render()
    {
        $userRating = Rating::where('company_id', $this->company->id)
            ->where('user_id', auth()->id())
            ->value('rating');
        $stars = $userRating ?? $this->company->getRating();
        $starColor = isset($userRating) ? '#2684FC' : '#FFA41C';
        $starBorderColor = isset($userRating) ? 'blue' : '#E5944D';

        return view('livewire.company-rating', compact('userRating', 'stars', 'starColor', 'starBorderColor'));
    }

}
