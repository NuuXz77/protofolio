<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update "Proyek" link to point to index page
        DB::table('menu_items')
            ->where('href', '#projects')
            ->update(['href' => '/proyek']);

        // Update "Hasil Service" link to point to index page
        DB::table('menu_items')
            ->where('href', '#service-results')
            ->update(['href' => '/hasil-service']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert links back to fragment anchors
        DB::table('menu_items')
            ->where('href', '/proyek')
            ->update(['href' => '#projects']);

        DB::table('menu_items')
            ->where('href', '/hasil-service')
            ->update(['href' => '#service-results']);
    }
};
