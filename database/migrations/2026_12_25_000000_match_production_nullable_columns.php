<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** The live database allows blanks in these columns, but the original migrations did not. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('organizations', function (Blueprint $table) {
            $table->integer('created_by_user_id')->nullable()->change();
            $table->integer('status')->nullable()->change();
        });
        Schema::table('organization_reviews', function (Blueprint $table) {
            $table->longText('response_update')->nullable()->change();
        });
    }

    public function down(): void {}
};
