<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->string('slug')->unique()->after('name')->nullable();
        });

        \App\Models\Company::all()->each(function ($company) {
            $uniqueSlug = \Str::slug($company->name);
            $i = 1;
            while (\App\Models\Company::where('slug', $uniqueSlug)->exists()) {
                $uniqueSlug = \Str::slug($company->name) . '-' . $i;
                $i++;
            }

            $company->update(['slug' => $uniqueSlug]);
        });
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
};
