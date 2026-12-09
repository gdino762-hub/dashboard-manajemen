<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('pengumumen') && ! Schema::hasTable('pengumumans')) {
            Schema::rename('pengumumen', 'pengumumans');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('pengumumans') && ! Schema::hasTable('pengumumen')) {
            Schema::rename('pengumumans', 'pengumumen');
        }
    }
};
