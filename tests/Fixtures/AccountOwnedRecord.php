<?php

namespace Tests\Fixtures;

use App\Concerns\BelongsToAccount;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Minimal customer model for testing `BelongsToAccount` and
 * `AccountOwnedPolicy` before the first real customer model exists.
 */
#[Fillable(['name'])]
class AccountOwnedRecord extends Model
{
    use BelongsToAccount;

    /**
     * Create the backing table as a MySQL temporary table: unlike a regular
     * CREATE TABLE it does not commit the test's database transaction, and
     * it disappears with the connection.
     */
    public static function createTable(): void
    {
        Schema::create('account_owned_records', function (Blueprint $table): void {
            $table->temporary();
            $table->id();
            $table->unsignedBigInteger('account_id');
            $table->string('name');
            $table->timestamps();
        });
    }
}
