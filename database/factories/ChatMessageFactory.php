<?php

namespace Database\Factories;

use App\Models\Chat;
use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class ChatMessageFactory extends Factory
{
    protected $model = ChatMessage::class;

    public function definition(): array
    {
        return [
            'created_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'updated_at' => Carbon::now(),
            'message' => $this->faker->sentence,

            'user_id' => User::factory(),
            'chat_id' => Chat::factory(),
        ];
    }
}
