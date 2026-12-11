<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table): void {
            $table->foreignId('matched_variant_id')->nullable()->constrained('page_variants')->nullOnDelete();
            $table->foreignId('fallback_variant_id')->nullable()->constrained('page_variants')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('fallback_variant_id');
            $table->dropConstrainedForeignId('matched_variant_id');
        });
    }
};
