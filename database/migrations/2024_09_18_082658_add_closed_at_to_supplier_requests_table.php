<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('supplier_requests', function (Blueprint $table) {
            $table->timestamp('closed_at')->nullable();
        });

        \App\Models\SupplierRequest::all()->each(function ($supplierRequest) {
            if ($supplierRequest->state == 'active') {
                $supplierRequest->update(['closed_at' => now()->addDays(15)]);
            } else {
                $supplierRequest->update(['closed_at' => $supplierRequest->updated_at]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('supplier_requests', function (Blueprint $table) {
            $table->dropColumn('closed_at');
        });
    }
};
