<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('buyer_publications', function (Blueprint $table) {
            $table->foreignId('buyer_publication_id')->nullable()->constrained()->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('buyer_publications', function (Blueprint $table) {
            $table->dropForeign(['buyer_publication_id']);
            $table->dropColumn('buyer_publication_id');
        });
    }
};
