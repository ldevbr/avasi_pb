<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('creative_searches', function (Blueprint $table): void {
            $table->string('search_type', 20)->default('keyword')->after('term');
        });
    }

    public function down(): void
    {
        Schema::table('creative_searches', function (Blueprint $table): void {
            $table->dropColumn('search_type');
        });
    }
};
