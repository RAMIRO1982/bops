<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contacting_company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('contacted_company_id')->constrained('companies')->cascadeOnDelete();
            $table->timestamps();
            $table->dateTime('contacted_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_contacts');
    }
};
