<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('certifications', function (Blueprint $table) {
            $table->boolean('verified')->default(false);
        });

        \App\Models\Certification::all()->each->update(['verified' => true]);
    }

    public function down(): void
    {
        Schema::table('certifications', function (Blueprint $table) {
            $table->dropColumn('verified');
        });
    }
};
