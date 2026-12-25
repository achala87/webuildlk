<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
 * Saving a pledge updates the existing row for the same user and pledge.
 * MySQL accepted that without a matching unique index (and stored repeats);
 * SQLite refuses to save at all. Keep each person's first pledge, then add the index.
 */
return new class extends Migration
{
    public function up(): void
    {
        $keep = DB::table('user_pledges')->selectRaw('min(id) as id')->groupBy('user_id', 'pledge_id')->pluck('id');
        DB::table('user_pledges')->whereNotIn('id', $keep)->delete();

        Schema::table('user_pledges', function (Blueprint $table) {
            $table->unique(['user_id', 'pledge_id']);
        });
    }

    public function down(): void
    {
        Schema::table('user_pledges', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'pledge_id']);
        });
    }
};
