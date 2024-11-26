<?php

use App\Models\SupplierRequest;
use App\Models\User;

use Livewire\Volt\Volt;
use function Pest\Laravel\actingAs;

it('buyers can ask for help if they do not found suppliers', function () {
    // Given a buyer and a supplier request
    $buyer = User::factory()->buyer()->create();
    $supplierRequest = SupplierRequest::factory()->recycle($buyer)->create([
        'sos' => false,
    ]);

    // When visit the supplier request, the buyer can ask for help
    actingAs($buyer);

    // Then the buyer should see the "Ask for help" button
    Volt::test('SupplierRequestSOS', ['supplierRequest' => $supplierRequest])
        ->assertSee(__('Send your request to our advisors to receive extra help'))
        ->call('askForHelp')
        ->assertSee(__('One of our advisors will contact you shortly to provide you with support'));
});


