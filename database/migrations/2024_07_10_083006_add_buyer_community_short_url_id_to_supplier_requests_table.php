<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('supplier_requests', function (Blueprint $table) {
            $table->unsignedBigInteger('buyer_community_short_url_id')->nullable();
            $table->foreign('buyer_community_short_url_id')->references('id')->on('short_urls')->onDelete('set null');
        });

        \App\Models\SupplierRequest::all()
            ->each(function ($supplierRequest) {
                $buyerCommunityShortURL = app(\AshAllenDesign\ShortURL\Classes\Builder::class)
                    ->destinationUrl(route('buyer-communities.index') . '?request_numbers[0]=' . $supplierRequest->id)
                    ->make();

                $supplierRequest->update(['buyer_community_short_url_id' => $buyerCommunityShortURL->id]);
            });
    }

    public function down(): void
    {
        Schema::table('supplier_requests', function (Blueprint $table) {
            $table->dropForeign(['buyer_community_short_url_id']);
            $table->dropColumn('buyer_community_short_url_id');
        });
    }
};
