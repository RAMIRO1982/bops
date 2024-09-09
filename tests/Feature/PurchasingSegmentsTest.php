<?php

it('can add purchasing segments', function () {
    // Given we have a buyer and a segment
    $user = \App\Models\User::factory()->buyer()->create();

    $segment = \App\Models\Segment::factory()->create();

    \Pest\Laravel\actingAs($user);
    \Pest\Livewire\livewire(\App\Livewire\PurchasingSegments::class)
        ->assertSee($segment->name)
        ->fireEvent('add-purchasing-segments', $segment->id);

    expect($user->refresh()->purchasingSegments()->count())->toBe(1);

    \Pest\Livewire\livewire(\App\Livewire\PurchasingSegments::class)
        ->fireEvent('remove-purchasing-segments');

    expect($user->refresh()->purchasingSegments()->count())->toBe(0);
});
