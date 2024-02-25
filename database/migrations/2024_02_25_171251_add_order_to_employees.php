<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->integer('order')->default(0);
            $table->string('description')->nullable();
        });

        \App\Models\Employee::all()->each(function ($employee) {
            $employee->update([
                'description' => $employee->detail,
            ]);
        });

        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn('detail');
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn('order');
            $table->string('detail')->nullable();
        });

        \App\Models\Employee::all()->each(function ($employee) {
            $employee->detail = $employee->description;
            $employee->save();
        });

        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn('description');
        });
    }
};
