<?php

test('When a guest click company rating, the company reviews modal should appear', function () {
    // Given a company with reviews
    $company = \App\Models\Company::factory()->create();

    $reviews = \App\Models\Review::factory()->count(5)->create([
        'company_id' => $company->id
    ]);

    // When a guest click the company rating, the company reviews modal should appear
    \Pest\Livewire\livewire(\App\Livewire\CompanyReviews::class)
        ->fireEvent('show-reviews', $company->id)
        ->assertSet('showModal', true)
        ->assertSee(__('Product/service compliance with requirements'))
        ->assertSee($company->getRating('product_service'))
        ->assertSee(__('On-time delivery'))
        ->assertSee($company->getRating('punctuality'))
        ->assertSee(__('Clear communication'))
        ->assertSee($company->getRating('communication'))
        ->assertSee(__('Value for money'))
        ->assertSee($company->getRating('value_for_money'))
        ->assertSee(__('Customer support'))
        ->assertSee($company->getRating('customer_support'))
        ->assertSee($company->getRating())
        ->assertSee($company->reviews()->count())
        ->assertSee(__('reviews'))
        ->assertDontSee(__('Enter supplier rating'))
        ->assertSee($reviews[0]->user->name)
        ->assertSee($reviews[0]->user->getRating($company->id))
        ->assertSee($reviews[0]->user->company->name)
        ->assertSee($reviews[0]->user->company->department)
        ->assertSee($reviews[0]->user->company->position)
        ->assertSee($reviews[0]->created_at->diffForHumans())
        ->assertSee(__('Product/service purchased'))
        ->assertSee($reviews[0]->product_service_description)
        ->assertSee(__('Comments'))
        ->assertSee($reviews[0]->comments);
});

test('When a buyer click companies rating, the rating button should appeared on company reviews modal if the buyer have not left a review', function () {
    // Given we have a buyer and a company
    $needs = \App\Models\Need::factory()->create([
        'type' => 'buyer'
    ]);

    $buyer = \App\Models\User::factory()->create([
        'need_id' => $needs->id
    ]);

    $company = \App\Models\Company::factory()->create();

    // When the buyer click the company rating
    \Pest\Laravel\actingAs($buyer);

    \Pest\Livewire\livewire(\App\Livewire\CompanyReviews::class)
        ->fireEvent('show-reviews', $company->id)
        ->assertSee(__('Enter supplier rating'));
});

test('When a buyer click companies rating, the rating button should not appeared on company reviews modal when the buyer have left a review', function () {
    // Given we have a buyer and a company
    $needs = \App\Models\Need::factory()->create([
        'type' => 'buyer'
    ]);

    $buyer = \App\Models\User::factory()->create([
        'need_id' => $needs->id
    ]);

    $company = \App\Models\Company::factory()->create();

    \App\Models\Review::factory()->create([
        'user_id' => $buyer->id,
        'company_id' => $company->id
    ]);

    // When the buyer click the company rating
    \Pest\Laravel\actingAs($buyer);

    \Pest\Livewire\livewire(\App\Livewire\CompanyReviews::class)
        ->fireEvent('show-reviews', $company->id)
        ->assertDontSee(__('Enter supplier rating'));
});

test('When a reviews comment is null or empty, the "Comments" div is hidden', function () {
    // Given a company with reviews
    $company = \App\Models\Company::factory()->create();

    App\Models\Review::factory()->create([
        'company_id' => $company->id,
        'comments' => null
    ]);

    App\Models\Review::factory()->create([
        'company_id' => $company->id,
        'comments' => ''
    ]);

    \Pest\Livewire\livewire(\App\Livewire\CompanyReviews::class)
        ->fireEvent('show-reviews', $company->id)
        ->assertSet('showModal', true)
        ->assertDontSee(__('Comments'));
});

test('sellers cannot rate a company', function () {
    // Given a company and a seller
    $company = \App\Models\Company::factory()->create();
    $needs = \App\Models\Need::factory()->create([
        'type' => 'seller'
    ]);
    $seller = \App\Models\User::factory()->create([
        'need_id' => $needs->id
    ]);

    // When the seller visit the company profile
    \Pest\Laravel\actingAs($seller);

    // Then the seller should not see the rate button
    \Pest\Livewire\livewire(\App\Livewire\CompanyReviews::class)
        ->fireEvent('show-reviews', $company->id)
        ->assertDontSee(__('Enter supplier rating'));
});
