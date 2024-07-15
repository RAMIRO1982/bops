<?php

namespace Database\Factories;

use App\Models\Chat;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class ChatFactory extends Factory
{
    protected $model = Chat::class;

    public function definition(): array
    {
        return [
            'created_at' => Carbon::now()->subDays(rand(2, 30)),
            'updated_at' => Carbon::now()->subDay(),
        ];
    }
}
