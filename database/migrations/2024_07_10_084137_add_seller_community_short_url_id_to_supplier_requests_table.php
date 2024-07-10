<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('supplier_requests', function (Blueprint $table) {
            $table->unsignedBigInteger('seller_community_short_url_id')->nullable();
            $table->foreign('seller_community_short_url_id')->references('id')->on('short_urls')->onDelete('set null');
        });

        \App\Models\SupplierRequest::all()
            ->each(function ($supplierRequest) {
                $sellerCommunityShortURL = app(\AshAllenDesign\ShortURL\Classes\Builder::class)
                    ->destinationUrl(route('seller-opportunities.index') . '?request_numbers[0]=' . $supplierRequest->id)
                    ->make();

                $supplierRequest->update(['seller_community_short_url_id' => $sellerCommunityShortURL->id]);
            });
    }

    public function down(): void
    {
        Schema::table('supplier_requests', function (Blueprint $table) {
            $table->dropForeign(['seller_community_short_url_id']);
            $table->dropColumn('seller_community_short_url_id');
        });
    }
};
