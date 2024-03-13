<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::dropIfExists('segment_user');
    }

    public function down(): void
    {
        Schema::create('segment_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('segment_id')->constrained();
            $table->foreignId('user_id')->constrained();
            $table->timestamps();
        });
    }
};
