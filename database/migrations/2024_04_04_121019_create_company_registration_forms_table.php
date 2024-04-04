<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('company_registration_forms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained();
            $table->integer('form');
            $table->string('user_type');
            $table->boolean('completed');
            $table->timestamps();
        });

        \App\Models\Company::all()->each(function ($company) {
            $company->companyRegistrationForms()->createMany([
                ['form' => 1, 'user_type' => 'any', 'completed' => 1],
                ['form' => 2, 'user_type' => 'any', 'completed' => 0],
                ['form' => 3, 'user_type' => 'any', 'completed' => 0],
                ['form' => 4, 'user_type' => 'seller', 'completed' => 0],
                ['form' => 5, 'user_type' => 'any', 'completed' => 0],
                ['form' => 6, 'user_type' => 'any', 'completed' => 0],
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_registration_forms');
    }
};
