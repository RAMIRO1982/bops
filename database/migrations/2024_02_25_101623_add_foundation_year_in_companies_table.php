<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->year('foundation_year')->nullable();
            $table->dropForeign(['foundation_id']);
            $table->dropColumn('foundation_id');
        });
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->foreignId('foundation_id')->nullable()->constrained();
            $table->dropColumn('foundation_year');
        });
    }
};
