<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('foundations', function (Blueprint $table) {
            $table->id();
            $table->string('description');
            $table->integer('order');
            $table->timestamps();
        });

        Schema::table('companies', function (Blueprint $table) {
            $table->foreignId('foundation_id')->nullable()->constrained();
        });

        DB::table('experiences')->get()->each(function ($experience) {
            $foundation = \App\Models\Foundation::create([
                'description' => $experience->detail,
                'order' => $experience->order,
            ]);

            $experience->companies->each(function ($company) use ($foundation) {
                $company->update(['foundation_id' => $foundation->id]);
            });
        });

        Schema::table('companies', function (Blueprint $table) {
            $table->dropForeign(['experience_id']);
            $table->dropColumn('experience_id');
        });

        Schema::drop('experiences');
    }

    public function down(): void
    {
        Schema::create('experiences', function (Blueprint $table) {
            $table->id();
            $table->string('detail');
            $table->integer('order');
            $table->timestamps();
        });

        Schema::table('companies', function (Blueprint $table) {
            $table->foreignId('experience_id')->nullable()->constrained();
        });

        \App\Models\Foundation::all()->each(function ($foundation) {
            $experienceId = DB::table('experiences')->insertGetId([
                'detail' => $foundation->description,
                'order' => $foundation->order,
            ]);

            $foundation->companies->each(function ($company) use ($experienceId) {
                $company->update(['experience_id' => $experienceId]);
            });
        });

        Schema::table('companies', function (Blueprint $table) {
            $table->dropForeign(['foundation_id']);
            $table->dropColumn('foundation_id');
        });

        Schema::drop('foundations');
    }
};
