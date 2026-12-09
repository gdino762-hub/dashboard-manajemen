<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tugas', function (Blueprint $table) {
            $table->string('status')->default('proses')->after('tanggal_selesai');
        });

        DB::table('tugas')
            ->whereDate('tanggal_selesai', '<', now()->toDateString())
            ->update(['status' => 'selesai']);
    }

    public function down(): void
    {
        Schema::table('tugas', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
