<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->integer('order')->default(0);
            $table->string('description')->nullable();
        });

        \App\Models\Sale::all()->each(function ($sale) {
            $sale->update([
                'description' => $sale->detail,
            ]);
        });

        Schema::table('sales', function (Blueprint $table) {
            $table->dropColumn('detail');
        });
    }

    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->string('detail');
        });

        \App\Models\Sale::all()->each(function ($sale) {
            $sale->detail = $sale->description;
            $sale->save();
        });

        Schema::table('sales', function (Blueprint $table) {
            $table->dropColumn('order');
            $table->dropColumn('description');
        });
    }
};
