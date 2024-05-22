<?php

test('getRating method returns an average of ratings', function () {
    // Given a company with rating
    $review = \App\Models\Review::factory()->create();

    // When we call getRating method
    $rating = (float) $review->getRating();

    // Then it should return an average of ratings
    $average = ($review->product_service_rating + $review->punctuality + $review->communication + $review->value_for_money + $review->customer_support) / 5;

    $average = (float) number_format($average, 1, '.', '');
    expect($rating)->toBe($average);
});
