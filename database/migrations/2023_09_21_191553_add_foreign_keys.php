<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('employee_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('sale_id')->nullable()->constrained()->onDelete('set null');
        });

        Schema::table('cities', function (Blueprint $table) {
            $table->foreignId('country_id')->nullable()->constrained()->onDelete('set null');
        });

        Schema::table('segments', function (Blueprint $table) {
            $table->foreignId('service_id')->nullable()->constrained()->onDelete('set null');
        });

    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['employee_id']);
            $table->dropForeign(['sale_id']);
        });

        Schema::table('cities', function (Blueprint $table) {
            $table->dropForeign(['country_id']);
        });

        Schema::table('segments', function (Blueprint $table) {
            $table->dropForeign(['service_id']);
        });
    }
};
