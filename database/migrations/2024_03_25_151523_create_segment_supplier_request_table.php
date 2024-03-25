<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('segment_supplier_request', function (Blueprint $table) {
            $table->id();
            $table->foreignId('segment_id')->constrained();
            $table->foreignId('supplier_request_id')->constrained();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('segment_supplier_request');
    }
};
