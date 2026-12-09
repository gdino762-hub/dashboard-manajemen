<?php

namespace Tests\Feature;

use App\Models\Izin;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class IzinFeatureTest extends TestCase
{
    use DatabaseTransactions;

    private array $createdFiles = [];

    protected function tearDown(): void
    {
        foreach ($this->createdFiles as $path) {
            if (File::exists($path)) {
                File::delete($path);
            }
        }

        parent::tearDown();
    }

    private function makeUser(string $jabatan, string $suffix): User
    {
        return User::create([
            'nama' => 'Test ' . $jabatan . ' ' . $suffix,
            'email' => 'test_' . strtolower($jabatan) . '_' . $suffix . '@example.com',
            'jabatan' => $jabatan,
            'is_tugas' => false,
            'password' => Hash::make('password123'),
        ]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get(route('izin.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_karyawan_can_view_create_and_cancel_pending_izin_with_attachment(): void
    {
        $karyawan = $this->makeUser('Karyawan', uniqid());
        $otherKaryawan = $this->makeUser('Karyawan', uniqid());

        Izin::create([
            'user_id' => $otherKaryawan->id,
            'jenis_izin' => 'Cuti',
            'tanggal_mulai' => '2026-12-01',
            'tanggal_selesai' => '2026-12-02',
            'keterangan' => 'Izin milik karyawan lain',
            'status' => 'menunggu',
        ]);

        $indexResponse = $this->actingAs($karyawan)->get(route('izin.index'));
        $indexResponse->assertOk();
        $indexResponse->assertSee('Form Pengajuan Izin');
        $indexResponse->assertSee('Riwayat Pengajuan Saya');
        $indexResponse->assertDontSee('Monitoring Semua Izin Karyawan');
        $indexResponse->assertDontSee('Izin milik karyawan lain');

        $file = UploadedFile::fake()->create('surat_dokter.pdf', 120, 'application/pdf');

        $storeResponse = $this->actingAs($karyawan)->post(route('izin.store'), [
            'jenis_izin' => 'Sakit',
            'tanggal_mulai' => '2026-11-28',
            'tanggal_selesai' => '2026-11-29',
            'keterangan' => 'Demam tinggi perlu istirahat.',
            'bukti' => $file,
        ]);

        $storeResponse->assertRedirect(route('izin.index'));
        $storeResponse->assertSessionHas('success', 'Pengajuan izin berhasil dikirim.');

        $izin = Izin::where('user_id', $karyawan->id)->first();
        $this->assertNotNull($izin);
        $this->assertSame('menunggu', $izin->status);
        $this->assertNotNull($izin->bukti);

        $uploadedPath = public_path('uploads/izin/' . $izin->bukti);
        $this->createdFiles[] = $uploadedPath;
        $this->assertTrue(File::exists($uploadedPath));

        $deleteResponse = $this->actingAs($karyawan)->delete(route('izin.destroy', $izin->id));
        $deleteResponse->assertRedirect(route('izin.index'));
        $deleteResponse->assertSessionHas('success', 'Pengajuan izin berhasil dihapus.');
        $this->assertDatabaseMissing('izins', ['id' => $izin->id]);
        $this->assertFalse(File::exists($uploadedPath));
    }

    public function test_karyawan_validation_and_authorization_guards(): void
    {
        $karyawan = $this->makeUser('Karyawan', uniqid());
        $otherKaryawan = $this->makeUser('Karyawan', uniqid());

        $invalidDateResponse = $this->actingAs($karyawan)->post(route('izin.store'), [
            'jenis_izin' => 'Izin',
            'tanggal_mulai' => '2026-11-30',
            'tanggal_selesai' => '2026-11-28',
            'keterangan' => 'Tanggal terbalik',
        ]);
        $invalidDateResponse->assertSessionHasErrors('tanggal_selesai');

        $approvedIzin = Izin::create([
            'user_id' => $karyawan->id,
            'jenis_izin' => 'Izin',
            'tanggal_mulai' => '2026-11-25',
            'tanggal_selesai' => '2026-11-25',
            'keterangan' => 'Keperluan keluarga',
            'status' => 'disetujui',
        ]);

        $otherIzin = Izin::create([
            'user_id' => $otherKaryawan->id,
            'jenis_izin' => 'Sakit',
            'tanggal_mulai' => '2026-11-26',
            'tanggal_selesai' => '2026-11-26',
            'keterangan' => 'Sakit kepala',
            'status' => 'menunggu',
        ]);

        $this->actingAs($karyawan)
            ->patch(route('izin.status', $approvedIzin->id), ['status' => 'ditolak'])
            ->assertForbidden();

        $this->actingAs($karyawan)
            ->delete(route('izin.destroy', $approvedIzin->id))
            ->assertForbidden();

        $this->actingAs($karyawan)
            ->delete(route('izin.destroy', $otherIzin->id))
            ->assertForbidden();
    }

    public function test_admin_can_view_all_izin_update_status_and_delete(): void
    {
        $admin = $this->makeUser('Admin', uniqid());
        $karyawan = $this->makeUser('Karyawan', uniqid());

        $izin = Izin::create([
            'user_id' => $karyawan->id,
            'jenis_izin' => 'Cuti',
            'tanggal_mulai' => '2026-12-03',
            'tanggal_selesai' => '2026-12-05',
            'keterangan' => 'Cuti tahunan keluarga',
            'status' => 'menunggu',
        ]);

        $indexResponse = $this->actingAs($admin)->get(route('izin.index'));
        $indexResponse->assertOk();
        $indexResponse->assertSee('Monitoring Semua Izin Karyawan');
        $indexResponse->assertSee($karyawan->nama);
        $indexResponse->assertSee('Cuti tahunan keluarga');

        $updateResponse = $this->actingAs($admin)->patch(route('izin.status', $izin->id), [
            'status' => 'disetujui',
            'catatan_admin' => 'Disetujui, harap selesaikan serah terima tugas.',
        ]);

        $updateResponse->assertRedirect(route('izin.index'));
        $updateResponse->assertSessionHas('success', 'Status pengajuan izin berhasil diperbarui.');

        $izin->refresh();
        $this->assertSame('disetujui', $izin->status);
        $this->assertSame('Disetujui, harap selesaikan serah terima tugas.', $izin->catatan_admin);

        $deleteResponse = $this->actingAs($admin)->delete(route('izin.destroy', $izin->id));
        $deleteResponse->assertRedirect(route('izin.index'));
        $this->assertDatabaseMissing('izins', ['id' => $izin->id]);
    }
}
