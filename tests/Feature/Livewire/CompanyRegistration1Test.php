<?php

use App\Livewire\CompanyRegistration1;
use App\Livewire\CompanyRegistrationReminder;
use App\Models\Company;
use App\Models\Department;
use App\Models\Position;
use App\Models\Segment;
use App\Models\User;
use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->segments = Segment::factory(3)->create();
});
it('When the user is a buyer, the page title is "Buyer Information"',
    function () {
        // Given a buyer and an incomplete company
        $buyer = User::factory()
            ->buyer()
            ->for(Company::factory()->create())
            ->create();

        actingAs($buyer);

        livewire(CompanyRegistration1::class, ['purchasingSegments' => $this->segments])
            ->assertSee(__('Buyer Information'));
    });

it('When the user is a seller, the page title is "Seller Information"',
    function () {
        // Given a seller and an incomplete company
        $seller = User::factory()
            ->seller()
            ->for(Company::factory()->create())
            ->create();

        actingAs($seller);

        livewire(CompanyRegistration1::class, ['purchasingSegments' => $this->segments])
            ->assertSee(__('Seller Information'));
    });

it('When the "Remind me Later" button is clicked, then the form is hidden', function () {
    // Given a user and an incomplete company
    $user = User::factory()->create([
        'registration_reminder' => \Carbon\Carbon::now()->subHours(25),
    ]);

    // When the "Remind me Later" button is clicked, then the form is hidden
    actingAs($user);

    livewire(CompanyRegistrationReminder::class, ['segments' => $this->segments])
        ->dispatch('remind-me-later')
        ->assertDontSee(__('Buyer Information'))
        ->assertDontSee(__('Seller Information'));
});

it('When the "Next" button is clicked and the form is completed, then the data is stored in the database', function () {
    // Given a user and an incomplete company
    $user = User::factory()
        ->for(Company::factory()->create())
        ->create();

    $user->purchasingSegments()->attach($this->segments[0]->id);

    $position = Position::factory()->create();
    $department = Department::factory()->create();

    // When the "Next" button is clicked and the form is completed, then the data is stored in the database
    actingAs($user);

    livewire(CompanyRegistration1::class, ['purchasingSegments' => $this->segments])
        ->set('form1.purchasing_segments', [$this->segments[0]->id])
        ->assertSet('form1.purchasing_segments', [$this->segments[0]->id])
        ->set('form1.sales_email', 'sales@example.com')
        ->assertSet('form1.sales_email', 'sales@example.com')
        ->set('form1.position_id', $position->id)
        ->assertSet('form1.position_id', $position->id)
        ->set('form1.whatsapp', '123456789')
        ->assertSet('form1.whatsapp', '123456789')
        ->set('form1.phone', '123456789')
        ->assertSet('form1.phone', '123456789')
        ->set('form1.department_id', $department->id)
        ->assertSet('form1.department_id', $department->id)
        ->call('save')
        ->assertHasNoErrors()
        ->assertDispatched('next-registration-form');

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'sales_email' => 'sales@example.com',
        'position_id' => $position->id,
        'whatsapp' => '123456789',
        'phone' => '123456789',
        'department_id' => $department->id,
    ]);

    $this->assertDatabaseHas('segment_user', [
        'user_id' => $user->id,
        'segment_id' => $this->segments[0]->id,
    ]);
});


it('When the "Next" button is clicked and the form is completed, then the form 2 should be shown if active_registration_form is 2', function () {
    // Given a user and an incomplete company
    $user = User::factory()
        ->for(Company::factory()->create())
        ->create();

    $user->purchasingSegments()->attach($this->segments[0]->id);

    $position = Position::factory()->create();
    $department = Department::factory()->create();

    // When the "Next" button is clicked and the form is completed, then the form 2 should be shown
    actingAs($user);

    livewire(CompanyRegistration1::class, ['purchasingSegments' => $this->segments])
        ->set('form1.purchasing_segments', [$this->segments[0]->id])
        ->assertSet('form1.purchasing_segments', [$this->segments[0]->id])
        ->set('form1.sales_email', 'sales@example.com')
        ->assertSet('form1.sales_email', 'sales@example.com')
        ->set('form1.position_id', $position->id)
        ->assertSet('form1.position_id', $position->id)
        ->set('form1.whatsapp', '123456789')
        ->assertSet('form1.whatsapp', '123456789')
        ->set('form1.phone', '123456789')
        ->assertSet('form1.phone', '123456789')
        ->set('form1.department_id', $department->id)
        ->assertSet('form1.department_id', $department->id)
        ->call('save')
        ->assertHasNoErrors()
        ->assertDispatched('next-registration-form');

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'sales_email' => 'sales@example.com',
        'position_id' => $position->id,
        'whatsapp' => '123456789',
        'phone' => '123456789',
        'department_id' => $department->id,
    ]);

    $this->assertDatabaseHas('segment_user', [
        'user_id' => $user->id,
        'segment_id' => $this->segments[0]->id,
    ]);
});

it('When the purchasing segments field is empty, the user is a buyer and the "Next" button is clicked, then the error message should be shown',
    function () {
        // Given a buyer and an incomplete company
        $buyer = User::factory()
            ->buyer()
            ->for(Company::factory()->create())
            ->create();

        $position = Position::factory()->create();
        $department = Department::factory()->create();

        // When the "Next" button is clicked then the error message should be shown
        actingAs($buyer);

        livewire(CompanyRegistration1::class, ['purchasingSegments' => $this->segments])
            ->set('form1.purchasing_segments', [])
            ->assertSet('form1.purchasing_segments', [])
            ->set('form1.sales_email', 'sales@example.com')
            ->assertSet('form1.sales_email', 'sales@example.com')
            ->set('form1.position_id', $position->id)
            ->assertSet('form1.position_id', $position->id)
            ->set('form1.whatsapp', '123456789')
            ->assertSet('form1.whatsapp', '123456789')
            ->set('form1.phone', '123456789')
            ->assertSet('form1.phone', '123456789')
            ->set('form1.department_id', $department->id)
            ->assertSet('form1.department_id', $department->id)
            ->call('save')
            ->assertHasErrors('form1.purchasing_segments');
    });

it('When the sales_email field is empty, the user is a seller and the "Next" button is clicked, then the error message should be shown',
    function () {
        // Given a seller and an incomplete company
        $seller = User::factory()
            ->seller()
            ->for(Company::factory()->create())
            ->create();

        $seller->purchasingSegments()->attach($this->segments[0]->id);

        $position = Position::factory()->create();
        $department = Department::factory()->create();

        // When the "Next" button is clicked then the error message should be shown
        actingAs($seller);

        livewire(CompanyRegistration1::class, ['purchasingSegments' => $this->segments])
            ->set('form1.purchasing_segments', [$this->segments[0]->id])
            ->assertSet('form1.purchasing_segments', [$this->segments[0]->id])
            ->set('form1.sales_email', null)
            ->assertSet('form1.sales_email', null)
            ->set('form1.position_id', $position->id)
            ->assertSet('form1.position_id', $position->id)
            ->set('form1.whatsapp', '123456789')
            ->assertSet('form1.whatsapp', '123456789')
            ->set('form1.phone', '123456789')
            ->assertSet('form1.phone', '123456789')
            ->set('form1.department_id', [$department->id])
            ->assertSet('form1.department_id', [$department->id])
            ->call('save')
            ->assertHasErrors('form1.sales_email');
    });

it('When the whatsapp field is empty, the user is a seller and the "Next" button is clicked, then the error message should be shown',
    function () {
        // Given a seller and an incomplete company
        $seller = User::factory()
            ->seller()
            ->for(Company::factory()->create())
            ->create();

        $seller->purchasingSegments()->attach($this->segments[0]->id);

        $position = Position::factory()->create();
        $department = Department::factory()->create();

        // When the "Next" button is clicked then the error message should be shown
        actingAs($seller);

        livewire(CompanyRegistration1::class, ['purchasingSegments' => $this->segments])
            ->set('form1.purchasing_segments', [$this->segments[0]->id])
            ->assertSet('form1.purchasing_segments', [$this->segments[0]->id])
            ->set('form1.sales_email', 'sales@example.com')
            ->assertSet('form1.sales_email', 'sales@example.com')
            ->set('form1.position_id', $position->id)
            ->assertSet('form1.position_id', $position->id)
            ->set('form1.whatsapp', null)
            ->assertSet('form1.whatsapp', null)
            ->set('form1.phone', '123456789')
            ->assertSet('form1.phone', '123456789')
            ->set('form1.department_id', [$department->id])
            ->assertSet('form1.department_id', [$department->id])
            ->call('save')
            ->assertHasErrors('form1.whatsapp');
    });

it('see sales email helper message', function () {
    // Given a seller
    $seller = User::factory()
        ->seller()
        ->create();

    // Then the sales email helper message should be shown
    actingAs($seller);

    livewire(CompanyRegistration1::class, ['purchasingSegments' => $this->segments])
        ->assertSee(__('You must enter your corporate email'));

});

it('if it is a reminder, reminder text should be shown', function () {
    // Given a user and an incomplete company
    $user = User::factory()
        ->seller()
        ->for(Company::factory()->create())
        ->create();

    // When the user visits the component, then the reminder text should be shown
    actingAs($user);

    livewire(CompanyRegistration1::class, ['purchasingSegments' => $this->segments])
        ->set('reminder', true)
        ->assertSee(__('Increase your sales opportunities!'))
        ->assertSee(__('A little more information will allow you to stand out and be contacted easily.'));
});
