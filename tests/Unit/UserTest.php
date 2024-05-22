<?php

namespace Tests\Unit;

use App\Models\RequestSuggestion;
use App\Models\Segment;
use App\Models\User;

it('When a user can be deleted', function () {

    // Given a user with a purchasing segment, rating, supplier request, company and request suggestion
    $user = User::factory()->create();
    $user->purchasingSegments()->attach(Segment::factory()->create()->id);

    \App\Models\Rating::factory()->create([
        'user_id' => $user->id
    ]);

    \App\Models\SupplierRequest::factory()->create([
        'user_id' => $user->id
    ]);

    RequestSuggestion::factory()->create([
        'user_id' => $user->id
    ]);

    $user->company->update([
        'user_id' => $user->id
    ]);

    // When the user is deleted
    $user->delete();

    // Then the relationship with purchasing segment, rating, supplier request and company should be deleted
    $this->assertDatabaseMissing('segment_user', [
        'user_id' => $user->id,
    ]);

    $this->assertDatabaseMissing('ratings', [
        'user_id' => $user->id,
    ]);

    $this->assertDatabaseMissing('supplier_requests', [
        'user_id' => $user->id,
    ]);

    $this->assertDatabaseMissing('companies', [
        'user_id' => $user->id,
    ]);
});

it('user can be administrators', function () {
    // Given a user
    $user = User::factory()->create();

    // Then the user cannot access to the admin panel
    expect($user->admin)->toBeFalse();

    // When the user is an administrator
    $user->update(['admin' => true]);

    // Then the user can access to the admin panel
    expect($user->admin)->toBeTrue();
});

it('leftReview method returns if the user left a review to a company', function () {
    // Given a user, a company and a review
    $user = User::factory()->create();
    $company = \App\Models\Company::factory()->create();

    \App\Models\Review::factory()->create([
        'user_id' => $user->id,
        'company_id' => $company->id
    ]);

    // When we call getReview method
    $userReview = $user->leftReview($company->id);

    // Then it should return the review of the user
    $this->assertTrue($userReview);
});
