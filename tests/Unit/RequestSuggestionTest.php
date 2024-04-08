<?php

test('when a request suggestion is created, also is created a company', function () {
    $requestSuggestion = \App\Models\RequestSuggestion::factory()->create();

    $this->assertDatabaseHas('companies', [
        'name' => $requestSuggestion->company,
        'website' => $requestSuggestion->website,
        'confirmed' => false,
    ]);
});
