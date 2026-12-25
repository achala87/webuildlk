<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Reviewer remarks are added later, and the number of days is optional on the form. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('organization_reviews', function (Blueprint $table) {
            $table->longText('remarks')->nullable()->change();
            $table->float('days_taken_to_recieve_service')->nullable()->change();
        });
    }

    public function down(): void {}
};
