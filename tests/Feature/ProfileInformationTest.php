<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\Community;
use App\Models\Company;
use App\Models\Department;
use App\Models\Position;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Jetstream\Http\Livewire\UpdateProfileInformationForm;
use Livewire\Livewire;
use Tests\TestCase;

class ProfileInformationTest extends TestCase
{
    use RefreshDatabase;

    public function test_current_profile_information_is_available(): void
    {
        $this->actingAs($user = User::factory()->create());

        $component = Livewire::test(UpdateProfileInformationForm::class);

        $this->assertEquals($user->name, $component->state['name']);
        $this->assertEquals($user->email, $component->state['email']);
        $this->assertEquals($user->company_id, $component->state['company_id']);
        $this->assertEquals($user->position_id, $component->state['position_id']);
        $this->assertEquals($user->department_id, $component->state['department_id']);
        $this->assertEquals($user->community_id, $component->state['community_id']);
        $this->assertEquals($user->city_id, $component->state['city_id']);
        $this->assertEquals($user->whatsapp, $component->state['whatsapp']);
        $this->assertEquals($user->phone, $component->state['phone']);
    }

    public function test_profile_information_can_be_updated(): void
    {
        $company = Company::factory()->create();
        $position = Position::factory()->create();
        $department = Department::factory()->create();
        $city = City::factory()->create();
        $community = Community::factory()->create();

        $this->actingAs($user = User::factory()->create());

        Livewire::test(UpdateProfileInformationForm::class)
            ->set('state', [
                'name' => 'Test Name',
                'email' => 'test@example.com',
                'company_id' => $company->id,
                'position_id' => $position->id,
                'department_id' => $department->id,
                'community_id' => $community->id,
                'city_id' => $city->id,
                'whatsapp' => '1234567890',
                'phone' => '1234567890',
                'locale' => 'en',
            ])
            ->call('updateProfileInformation');

        $this->assertDatabaseHas('users', [
            'name' => 'Test Name',
            'email' => 'test@example.com',
            'company_id' => $company->id,
            'position_id' => $position->id,
            'department_id' => $department->id,
            'community_id' => $community->id,
            'city_id' => $city->id,
            'whatsapp' => '1234567890',
            'phone' => '1234567890',
            'locale' => 'en',
        ]);
    }
}
