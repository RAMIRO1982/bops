<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        DB::table('keywords')
            ->get()
            ->each(function ($keyword) {
                if(! DB::table('keyword_segment')
                    ->where('keyword_id', $keyword->id)
                    ->where('segment_id', $keyword->segment_id)
                    ->exists()
                    &&
                    DB::table('segments')
                        ->where('id', $keyword->segment_id)
                        ->exists())
                {
                    DB::table('keyword_segment')
                        ->insert([
                            'keyword_id' => $keyword->id,
                            'segment_id' => $keyword->segment_id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                }
            });

        Schema::table('keywords', function (Blueprint $table) {
            $table->dropForeign(['segment_id']);
            $table->dropColumn('segment_id');
        });
    }

    public function down()
    {
        Schema::table('keywords', function (Blueprint $table) {
            $table->foreignId('segment_id')->nullable()->constrained()->cascadeOnDelete();
        });

        DB::table('keyword_segment')
            ->get()
            ->each(function ($keywordSegment) {
                if(DB::table('segments')
                        ->where('id', $keywordSegment->segment_id)
                        ->exists()) {
                    DB::table('keywords')
                        ->where('id', $keywordSegment->keyword_id)
                        ->update(['segment_id' => $keywordSegment->segment_id]);
                }

            });

        Schema::dropIfExists('keyword_segment');
    }
};
