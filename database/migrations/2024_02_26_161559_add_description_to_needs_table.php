<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('needs', function (Blueprint $table) {
            $table->renameColumn('name', 'description');
            $table->string('type');
        });
    }

    public function down(): void
    {
        Schema::table('needs', function (Blueprint $table) {
            $table->renameColumn('description', 'name');
            $table->removeColumn('type');
        });
    }
};
