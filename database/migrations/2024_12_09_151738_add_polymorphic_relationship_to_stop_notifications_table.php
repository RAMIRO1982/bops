<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('stop_notifications', function (Blueprint $table) {

            if (Schema::hasColumn('stop_notifications', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }

            $table->unsignedBigInteger('notifiable_id');
            $table->string('notifiable_type');

            $table->index(['notifiable_id', 'notifiable_type']);
        });
    }

    public function down(): void
    {
        Schema::table('stop_notifications', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->dropColumn(['notifiable_id', 'notifiable_type']);
        });
    }
};
