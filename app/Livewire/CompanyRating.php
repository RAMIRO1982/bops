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
        $userRating = null;

        if (\Auth::check()) {
            $rating = Rating::where('company_id', $this->company->id)
                ->where('user_id', \Auth::id())
                ->first();

            if (isset($rating)) {
                $userRating = $rating->rating;
            }
        }

        $starColor = isset($userRating) ? '#2684FC' : '#FFA41C';
        $starBorderColor = isset($userRating) ? 'blue' : '#E5944D';

        $totalRating = $this->company
            ->ratings
            ->map(function ($rating) {
                return $rating->rating;
            })
            ->sum();

        $companyRating = $totalRating / $this->company->ratings->count();

        return view('livewire.company-rating', compact('userRating', 'companyRating', 'starColor', 'starBorderColor'));
    }
}
