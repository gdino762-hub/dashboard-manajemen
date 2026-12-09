<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sops', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('kategori');
            $table->text('isi');
            $table->boolean('is_penting')->default(false);
            $table->timestamps();
        });

        DB::table('sops')->insert([
            [
                'judul' => 'Aturan Pengerjaan Tugas Karyawan',
                'kategori' => 'Aturan Tugas',
                'isi' => "1. Setiap tugas wajib dicatat dan diberi tenggat waktu yang jelas sebelum dikerjakan.\n2. Karyawan bertanggung jawab penuh atas kualitas dan kelengkapan hasil pekerjaannya.\n3. Jika terdapat kendala, sampaikan kepada atasan maksimal 1x24 jam sejak kendala muncul.\n4. Tugas yang telah selesai wajib ditandai selesai pada sistem manajemen tugas.",
                'is_penting' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Standar Pelaporan Hasil Kerja',
                'kategori' => 'Standar Pelaporan',
                'isi' => "1. Laporan dibuat ringkas, jelas, dan menggunakan bahasa yang profesional.\n2. Sertakan ringkasan pekerjaan, kendala yang dihadapi, serta tindak lanjut yang dibutuhkan.\n3. Lampirkan bukti pendukung seperti dokumen, tangkapan layar, atau tautan hasil kerja.\n4. Laporan akhir dikirim paling lambat satu hari kerja setelah tugas dinyatakan selesai.",
                'is_penting' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Tata Tertib Tenggat Waktu',
                'kategori' => 'Tata Tertib',
                'isi' => "1. Setiap karyawan wajib mematuhi tanggal tenggat yang ditetapkan pada sistem.\n2. Pengajuan perpanjangan tenggat harus disertai alasan yang dapat dipertanggungjawabkan.\n3. Keterlambatan tanpa pemberitahuan akan dicatat sebagai catatan kinerja.\n4. Koordinasikan ulang prioritas tugas lebih awal apabila terdapat penambahan pekerjaan mendesak.",
                'is_penting' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sops');
    }
};
