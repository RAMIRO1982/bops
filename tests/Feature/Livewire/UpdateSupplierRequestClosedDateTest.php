<?php

use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->user = User::factory()->buyer()->create();
    $this->supplierRequest = \App\Models\SupplierRequest::factory()->recycle($this->user)->create();

    actingAs($this->user);
});

it('buyers can update closed_at datetime of a supplier request', function () {
    // Given a buyer and a supplier request
    livewire(\App\Livewire\EditSupplierRequestCloseDate::class)
        ->dispatch('show-supplier-request-close-at-modal', id: $this->supplierRequest->id)
        ->assertSet('showModal', true)
        ->assertSet('closedAt', $this->supplierRequest->closed_at->format('d/m/Y H:i'))
        ->assertSee(__('Schedule closing of responses'))
        ->dispatch('set-closed-at', closedAt: '')
        ->call('save')
        ->assertHasErrors('closedAt')
        ->dispatch('set-closed-at', closedAt: '01/06/1982 12:00')
        ->assertSet('closedAt', '01/06/1982 12:00')
        ->call('save')
        ->assertSet('showModal', false)
        ->assertHasNoErrors();


    // Then the closed_at datetime should be saved
    $this->assertDatabaseHas('supplier_requests', [
        'closed_at' => \Carbon\Carbon::createFromFormat('d/m/Y H:i', '01/06/1982 12:00')
    ]);
});
