<?php

test('when a request suggestion is created, also is created a company', function () {
    $requestSuggestion = \App\Models\RequestSuggestion::factory()->create();

    $this->assertDatabaseHas('companies', [
        'name' => $requestSuggestion->company,
        'website' => $requestSuggestion->website,
        'confirmed' => false,
    ]);
});

test('when a request suggestion is created, also is created a notification', function () {
    $requestSuggestion = \App\Models\RequestSuggestion::factory()->create();

    $this->assertDatabaseHas('notifications', [
        'type' => 'App\Notifications\SentRequestSuggestion',
    ]);
});

test('a suggestion can be deleted', function () {
    //Given a supplier request with a suggestion
    $requestSuggestion = \App\Models\RequestSuggestion::factory()->create([
        'supplier_request_id' => \App\Models\SupplierRequest::factory()->create()->id,
    ]);

    //When the suggestion is deleted
    $requestSuggestion->delete();

    //Then the suggestion is not in the database
    $this->assertDatabaseMissing('request_suggestions', [
        'id' => $requestSuggestion->id,
    ]);
});
