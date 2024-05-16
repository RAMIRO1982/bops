<?php

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

it('a logged user can see a company details', function () {
    // Given a logged user
    $user = \App\Models\User::factory()->create();

    // And a company
    $company = \App\Models\Company::factory()->create();

    // When the user visits the company details page
    $this->actingAs($user);

    $this->get(route('company.show', $company))
        ->assertSee($company->name);
});
