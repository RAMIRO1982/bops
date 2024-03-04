<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('coverages', function (Blueprint $table) {
            $table->id();
            $table->integer('coverageable_id');
            $table->string('coverageable_type');
            $table->timestamps();
        });

        \App\Models\City::all()->each(function ($city) {
            \App\Models\Coverage::create([
                'coverageable_id' => $city->id,
                'coverageable_type' => \App\Models\City::class,
            ]);
        });

        \App\Models\Country::all()->each(function ($country) {
            \App\Models\Coverage::create([
                'coverageable_id' => $country->id,
                'coverageable_type' => \App\Models\Country::class,
            ]);
        });

        \App\Models\Continent::all()->each(function ($continent) {
            \App\Models\Coverage::create([
                'coverageable_id' => $continent->id,
                'coverageable_type' => \App\Models\Continent::class,
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coverages');
    }
};
