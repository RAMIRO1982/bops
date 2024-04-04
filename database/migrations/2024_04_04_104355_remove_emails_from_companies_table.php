<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn('sales_email1');
            $table->dropColumn('sales_email2');
            $table->dropColumn('purchase_email1');
            $table->dropColumn('purchase_email2');
        });
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->string('sales_email1')->nullable();
            $table->string('sales_email2')->nullable();
            $table->string('purchase_email1')->nullable();
            $table->string('purchase_email2')->nullable();
        });
    }
};
