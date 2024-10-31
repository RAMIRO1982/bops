<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('search_conditions', function (Blueprint $table) {
            $table->id();
            $table->integer('conditionable_id');
            $table->string('conditionable_type');
            $table->string('condition');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('search_conditions');
    }
};
