<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Delivery profiles follow the `account_id` convention of every other
 * customer model (App\Concerns\BelongsToAccount).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('delivery_profiles', function (Blueprint $table): void {
            $table->dropForeign(['tenant_id']);
            $table->dropIndex('delivery_profiles_tenant_id_foreign');
        });

        Schema::table('delivery_profiles', function (Blueprint $table): void {
            $table->renameColumn('tenant_id', 'account_id');
        });

        Schema::table('delivery_profiles', function (Blueprint $table): void {
            $table->foreign('account_id')->references('id')->on('accounts')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('delivery_profiles', function (Blueprint $table): void {
            $table->dropForeign(['account_id']);
            $table->dropIndex('delivery_profiles_account_id_foreign');
        });

        Schema::table('delivery_profiles', function (Blueprint $table): void {
            $table->renameColumn('account_id', 'tenant_id');
        });

        Schema::table('delivery_profiles', function (Blueprint $table): void {
            $table->foreign('tenant_id')->references('id')->on('accounts')->cascadeOnDelete();
        });
    }
};
