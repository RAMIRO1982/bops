<?php

namespace Tests\Feature;

use App\Models\City;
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

        $this->actingAs($user = User::factory()->create());

        Livewire::test(UpdateProfileInformationForm::class)
            ->set('state', [
                'name' => 'Test Name',
                'email' => 'test@example.com',
                'company_id' => $company->id,
                'position_id' => $position->id,
                'department_id' => $department->id,
                'city_id' => $city->id,
                'whatsapp' => '1234567890',
                'phone' => '1234567890',
            ])
            ->call('updateProfileInformation');

        $this->assertEquals('Test Name', $user->fresh()->name);
        $this->assertEquals('test@example.com', $user->fresh()->email);
        $this->assertEquals($company->id, $user->fresh()->company_id);
        $this->assertEquals($position->id, $user->fresh()->position_id);
        $this->assertEquals($department->id, $user->fresh()->department_id);
        $this->assertEquals($city->id, $user->fresh()->city_id);
        $this->assertEquals('1234567890', $user->fresh()->whatsapp);
        $this->assertEquals('1234567890', $user->fresh()->phone);
    }
}
