<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->bigInteger('sales')->default(0);
            $table->dropForeign(['sale_id']);
            $table->dropColumn('sale_id');
        });
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->foreignId('sale_id')->nullable()->constrained();
            $table->dropColumn('sales');
        });
    }
};
