<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('delivery_profiles', function (Blueprint $table): void {
            $table->json('blocked_asns')->nullable();
            $table->boolean('block_datacenter_ips')->default(false);
            $table->json('required_query_params')->nullable();
            $table->boolean('block_empty_referer')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('delivery_profiles', function (Blueprint $table): void {
            $table->dropColumn(['blocked_asns', 'block_datacenter_ips', 'required_query_params', 'block_empty_referer']);
        });
    }
};
