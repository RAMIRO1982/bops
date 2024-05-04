<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

uses(RefreshDatabase::class);

it('When the "Cancel" button is clicked, then the modal is hidden', function () {
    // Given a user
    $user = \App\Models\User::factory()->create();

    // When the "Cancel" button is clicked, then the form is hidden
    actingAs($user);

    livewire(\App\Livewire\Feedback::class)
        ->set('showModal', true)
        ->dispatch('hide-feedback-modal')
        ->assertSet('showModal', false);
});

it('When the subject field is empty, and the "Send to BOPS" button is clicked, then an error message should be shown',
    function () {
        // Given a user
        $user = \App\Models\User::factory()->create();

        // When the "Send to BOPS" button is clicked and the form is completed, then an error message should be shown
        actingAs($user);

        livewire(\App\Livewire\Feedback::class)
            ->set('showModal', true)
            ->set('subject', '')
            ->assertSet('subject', '')
            ->set('email', 'some@email.com')
            ->assertSet('email', 'some@email.com')
            ->set('description', 'Some description')
            ->assertSet('description', 'Some description')
            ->call('save')
            ->assertHasErrors('subject');
    });

it('When the email field is empty, and the "Send to BOPS" button is clicked, then an error message should be shown',
    function () {
        // Given a user
        $user = \App\Models\User::factory()->create();

        // When the "Send to BOPS" button is clicked and the form is completed, then an error message should be shown
        actingAs($user);

        livewire(\App\Livewire\Feedback::class)
            ->set('showModal', true)
            ->set('subject', 'Some subject')
            ->assertSet('subject', 'Some subject')
            ->set('email', '')
            ->assertSet('email', '')
            ->set('description', 'Some description')
            ->assertSet('description', 'Some description')
            ->call('save')
            ->assertHasErrors('email');
    });

it('When the description field is empty, and the "Send to BOPS" button is clicked, then an error message should be shown',
    function () {
        // Given a user
        $user = \App\Models\User::factory()->create();

        // When the "Send to BOPS" button is clicked and the form is completed, then an error message should be shown
        actingAs($user);

        livewire(\App\Livewire\Feedback::class)
            ->set('showModal', true)
            ->set('subject', 'Some subject')
            ->assertSet('subject', 'Some subject')
            ->set('email', 'some@email.com')
            ->assertSet('email', 'some@email.com')
            ->set('description', '')
            ->assertSet('description', '')
            ->call('save')
            ->assertHasErrors('description');
    });

it('When the form is fully fill and the "Send to BOPS" button is clicked, then no error message should be shown',
    function () {
        // Given a user
        $user = \App\Models\User::factory()->create();

        // When the "Send to BOPS" button is clicked and the form is completed, then an error message should be shown
        actingAs($user);

        livewire(\App\Livewire\Feedback::class)
            ->set('showModal', true)
            ->set('subject', 'Some subject')
            ->assertSet('subject', 'Some subject')
            ->set('email', 'some@email.com')
            ->assertSet('email', 'some@email.com')
            ->set('description', 'Some description')
            ->assertSet('description', 'Some description')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('showModal', false)
            ->assertDispatched('notify');
        ;
    });
