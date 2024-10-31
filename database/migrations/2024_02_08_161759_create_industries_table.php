<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('industries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::table('segments', function (Blueprint $table) {
            $table->foreignId('industry_id')->nullable()->constrained();
        });

        DB::table('services')->get()->each(function ($service) {
            $industry = \App\Models\Industry::create(['name' => $service->name]);
            $service->segments->each(function ($segment) use ($industry) {
                $segment->update([
                    'industry_id' => $industry->id,
                ]);
            });
        });

        Schema::table('segments', function (Blueprint $table) {
            $table->dropForeign(['service_id']);
            $table->dropColumn('service_id');
        });

        Schema::drop('services');
    }

    public function down(): void
    {

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::table('segments', function (Blueprint $table) {
            $table->foreignId('service_id')->nullable()->constrained();
        });

        \App\Models\Industry::all()->each(function ($industry) {
            $serviceId = DB::table('services')->insertGetId(['name' => $industry->name]);
            $industry->segments->each(function ($segment) use ($serviceId) {
                $segment->update([
                    'service_id' => $serviceId,
                ]);
            });
        });

        Schema::table('segments', function (Blueprint $table) {
            $table->dropForeign(['industry_id']);
            $table->dropColumn('industry_id');
        });

        Schema::drop('industries');
    }
};
