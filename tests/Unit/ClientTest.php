<?php

test('A client can be deleted', function () {
    // Given a client related to a company
    $client = \App\Models\Client::factory()->create();
    $company = \App\Models\Company::factory()->create();
    $client->companies()->attach($company);

    // When the client is deleted
    $client->delete();

    // Then the client and the relationship with the company should be deleted
    $this->assertDatabaseMissing('clients', ['id' => $client->id]);
    $this->assertDatabaseMissing('client_company', ['client_id' => $client->id]);
});
