<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')
            ->where('jabatan', 'Karyawan')
            ->update(['is_tugas' => false]);

        $idYangMasihAktif = DB::table('tugas')
            ->where('status', 'proses')
            ->distinct()
            ->pluck('user_id');

        DB::table('users')
            ->whereIn('id', $idYangMasihAktif)
            ->update(['is_tugas' => true]);
    }

    public function down(): void
    {
        DB::table('users')
            ->where('jabatan', 'Karyawan')
            ->update(['is_tugas' => false]);

        $idYangPernahDitugaskan = DB::table('tugas')
            ->distinct()
            ->pluck('user_id');

        DB::table('users')
            ->whereIn('id', $idYangPernahDitugaskan)
            ->update(['is_tugas' => true]);
    }
};
