<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained();
            $table->foreignId('service_id')->constrained();
            $table->foreignId('country_id')->constrained();
            $table->foreignId('employee_id')->constrained();
            $table->foreignId('sale_id')->constrained();
        });
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            //
        });
    }
};
