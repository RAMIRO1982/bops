<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\Company;
use App\Models\Need;
use App\Models\Segment;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Fortify\Features;
use Laravel\Jetstream\Jetstream;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        if (!Features::enabled(Features::registration())) {
            $this->markTestSkipped('Registration support is not enabled.');

            return;
        }

        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_registration_has_cities(): void
    {
        $city = City::factory()->create();

        $this->get('/register')
            ->assertSee($city->name);
    }

    public function test_registration_has_how_can_bops_help_you(): void
    {
        $this->get('/register')
            ->assertSee(__('How can BOPS help you?'));
    }

    public function test_registration_screen_cannot_be_rendered_if_support_is_disabled(): void
    {
        if (Features::enabled(Features::registration())) {
            $this->markTestSkipped('Registration support is enabled.');

            return;
        }

        $response = $this->get('/register');

        $response->assertStatus(404);
    }

    public function test_new_users_without_a_registered_company_can_register(): void
    {
        if (!Features::enabled(Features::registration())) {
            $this->markTestSkipped('Registration support is not enabled.');

            return;
        }

        $segments = Segment::factory()->count(2)->create();

        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'company_name' => 'Test Company',
            'company_id' => '',
            'city' => City::factory()->create()->id,
            'industry_id' => $segments[0]->industry_id,
            'segments' => $segments[0]->id.','.$segments[1]->id,
            'needs' => Need::factory()->create()->id,
            'password' => 'password',
            'password_confirmation' => 'password',
            'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature(),
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(RouteServiceProvider::HOME);
    }

    public function test_new_users_with_a_registered_company_can_register(): void
    {
        if (!Features::enabled(Features::registration())) {
            $this->markTestSkipped('Registration support is not enabled.');

            return;
        }

        $company = Company::factory()->create();

        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'city' => City::factory()->create()->id,
            'company' => $company->name,
            'company_id' => $company->id,
            'segments' => null,
            'needs' => Need::factory()->create()->id,
            'password' => 'password',
            'password_confirmation' => 'password',
            'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature(),
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(RouteServiceProvider::HOME);
    }

    public function test_registration_has_helper_message_to_user_personal_email(): void
    {
        $this->get('/register')
            ->assertSee(__('You must enter your personal email'));
    }

}
