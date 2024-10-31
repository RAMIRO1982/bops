<?php

namespace App\Livewire;

use Livewire\Attributes\On;
use Livewire\Component;

class PurchasingSegments extends Component
{
    #[On('add-purchasing-segments')]
    public function addPurchasingSegments($id): void
    {
        if (! auth()->user()->purchasingSegments()->where('segment_id', $id)->exists()) {
            auth()->user()->purchasingSegments()->attach($id);
        }
    }

    #[On('remove-purchasing-segments')]
    public function removePurchasingSegments(): void
    {
        auth()->user()->purchasingSegments()->detach();
    }

    public function render()
    {
        $segments = \App\Models\Segment::orderBy('name')->get();
        $purchasingSegments = \DB::table('segment_user')->where('user_id', auth()->id())->get()->pluck('segment_id')->toArray();

        return view('livewire.purchasing-segments', compact('segments', 'purchasingSegments'));
    }
}
