<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table): void {
            $table->foreignId('delivery_profile_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('fallback_page_id')->nullable()->constrained('pages')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('fallback_page_id');
            $table->dropConstrainedForeignId('delivery_profile_id');
        });
    }
};
