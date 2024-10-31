<?php

use App\Livewire\Feedback;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->user = User::factory()->create();
    actingAs($this->user);
});

it('When the subject field is empty, and the "Send to BOPS" button is clicked, then an error message should be shown',
    function () {
        // Given a user, when the "Send to BOPS" button is clicked and the form is completed, then an error message should be shown
        livewire(Feedback::class)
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
        // Given a user, when the "Send to BOPS" button is clicked and the form is completed, then an error message should be shown
        livewire(Feedback::class)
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
        // Given a user, when the "Send to BOPS" button is clicked and the form is completed, then an error message should be shown
        livewire(Feedback::class)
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

it('When the description field is longer then 1000 characters, and the "Send to BOPS" button is clicked, then an error message should be shown',
    function () {
        // Given a user, when the "Send to BOPS" button is clicked and the form is completed, then an error message should be shown
        livewire(Feedback::class)
            ->set('showModal', true)
            ->set('subject', 'Some subject')
            ->assertSet('subject', 'Some subject')
            ->set('email', 'some@email.com')
            ->assertSet('email', 'some@email.com')
            ->set('description', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.')
            ->call('save')
            ->assertHasErrors('description');
    });

it('When the form is fully fill and the "Send to BOPS" button is clicked, then no error message should be shown',
    function () {
        // Given a user, when the "Send to BOPS" button is clicked and the form is completed, then an error message should be shown
        livewire(Feedback::class)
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
    });
