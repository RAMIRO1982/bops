<?php

namespace Database\Factories;

use App\Models\StopNotification;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class StopNotificationFactory extends Factory
{
    protected $model = StopNotification::class;

    public function definition(): array
    {
        return [
            'notification_type' => $this->faker->word(),
            'user_id' => User::factory(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
