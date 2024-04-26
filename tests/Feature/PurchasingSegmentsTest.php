<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('can add purchasing segments', function () {
    // Given we have a buyer and a segment
    $needs = \App\Models\Need::factory()->create([
        'type' => 'buyer',
    ]);

    $user = \App\Models\User::factory()->create([
        'need_id' => $needs->id,
    ]);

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
