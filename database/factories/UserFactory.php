<?php

namespace Database\Factories;

use App\Models\City;
use App\Models\Company;
use App\Models\Department;
use App\Models\Need;
use App\Models\Position;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Laravel\Jetstream\Features;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // password
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'remember_token' => Str::random(10),
            'profile_photo_path' => null,
            'current_team_id' => null,
            'city_id' => function () {
                return City::factory()->create()->id;
            },
            'company_id' => function () {
                return Company::factory()->create()->id;
            },
            'need_id' => function () {
                return Need::factory()->create()->id;
            },
            'position_id' => function () {
                return Position::factory()->create()->id;
            },
            'department_id' => function () {
                return Department::factory()->create()->id;
            },
            'whatsapp' => $this->faker->phoneNumber(),
            'phone' => $this->faker->phoneNumber(),
            'sales_email' => $this->faker->unique()->safeEmail(),
            'completed_registration_form' => 0,
            'registration_reminder' => now(),
            'admin' => false,
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'email_verified_at' => null,
            ];
        });
    }

    /**
     * Indicate that the user should have a personal team.
     */
    public function withPersonalTeam(callable $callback = null): static
    {
        if (!Features::hasTeamFeatures()) {
            return $this->state([]);
        }

        return $this->has(
            Team::factory()
                ->state(fn(array $attributes, User $user) => [
                    'name' => $user->name.'\'s Team',
                    'user_id' => $user->id,
                    'personal_team' => true,
                ])
                ->when(is_callable($callback), $callback),
            'ownedTeams'
        );
    }
}
