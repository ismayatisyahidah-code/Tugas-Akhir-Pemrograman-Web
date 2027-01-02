<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\ProgramStudi;
use App\Models\MataKuliah;
use App\Models\KategoriArsip;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ArsipTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
    }

    private function buatMataKuliah(): MataKuliah
    {
        $prodi = ProgramStudi::create([
            'kode' => 'TI',
            'nama' => 'Teknik Informatika',
            'is_active' => true,
        ]);

        return MataKuliah::create([
            'program_studi_id' => $prodi->id,
            'kode' => 'IF101',
            'nama' => 'Pemrograman Web',
            'semester' => 3,
            'is_active' => true,
        ]);
    }

    private function buatKategori(string $jenis = 'soal'): KategoriArsip
    {
        return KategoriArsip::create([
            'nama' => $jenis === 'soal' ? 'Soal Ujian' : 'Materi Kuliah',
            'jenis' => $jenis,
            'is_active' => true,
        ]);
    }

    private function dataUnggahan(
        MataKuliah $mataKuliah,
        KategoriArsip $kategori
    ): array {
        return [
            'mata_kuliah_id' => $mataKuliah->id,
            'kategori_id' => $kategori->id,
            'judul' => 'Contoh Arsip Pengujian',
            'deskripsi' => 'Arsip untuk keperluan pengujian.',
            'semester' => 'ganjil',
            'tahun' => 2026,
            'file' => UploadedFile::fake()->create(
                'contoh.pdf',
                100,
                'application/pdf'
            ),
        ];
    }

    public function test_admin_can_upload_archive(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $mataKuliah = $this->buatMataKuliah();
        $kategori = $this->buatKategori('materi');

        $response = $this->actingAs($admin)->post(
            '/admin/arsip',
            $this->dataUnggahan($mataKuliah, $kategori)
        );

        $response->assertCreated();

        $this->assertDatabaseHas('arsip', [
            'judul' => 'Contoh Arsip Pengujian',
            'pengunggah_id' => $admin->id,
            'status_publikasi' => 'dipublikasikan',
        ]);

        $this->assertDatabaseHas('log_aktivitas', [
            'user_id' => $admin->id,
            'aksi' => 'unggah',
        ]);
    }

    public function test_student_can_submit_question_archive(): void
    {
        $mahasiswa = User::factory()->create([
            'role' => 'mahasiswa',
        ]);

        $mataKuliah = $this->buatMataKuliah();
        $kategori = $this->buatKategori('soal');

        $response = $this->actingAs($mahasiswa)->post(
            '/mahasiswa/pengajuan-arsip',
            $this->dataUnggahan($mataKuliah, $kategori)
        );

        $response->assertCreated();

        $this->assertDatabaseHas('pengajuan_arsip', [
            'judul' => 'Contoh Arsip Pengujian',
            'pengaju_id' => $mahasiswa->id,
            'status' => 'menunggu',
        ]);
    }

    public function test_student_cannot_submit_material_category(): void
    {
        $mahasiswa = User::factory()->create([
            'role' => 'mahasiswa',
        ]);

        $mataKuliah = $this->buatMataKuliah();
        $kategori = $this->buatKategori('materi');

        $response = $this->actingAs($mahasiswa)->post(
            '/mahasiswa/pengajuan-arsip',
            $this->dataUnggahan($mataKuliah, $kategori)
        );

        $response->assertUnprocessable();

        $this->assertDatabaseMissing('pengajuan_arsip', [
            'judul' => 'Contoh Arsip Pengujian',
        ]);
    }

    public function test_admin_can_approve_student_submission(): void
    {
        $mahasiswa = User::factory()->create([
            'role' => 'mahasiswa',
        ]);

        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $mataKuliah = $this->buatMataKuliah();
        $kategori = $this->buatKategori('soal');

        $submitResponse = $this->actingAs($mahasiswa)->post(
            '/mahasiswa/pengajuan-arsip',
            $this->dataUnggahan($mataKuliah, $kategori)
        );

        $submitResponse->assertCreated();

        $pengajuanId = $submitResponse->json('data.id');

        $response = $this->actingAs($admin)->postJson(
            "/admin/pengajuan-arsip/{$pengajuanId}/approve"
        );

        $response->assertOk();

        $this->assertDatabaseHas('pengajuan_arsip', [
            'id' => $pengajuanId,
            'status' => 'disetujui',
            'verifikator_id' => $admin->id,
        ]);

        $this->assertDatabaseHas('arsip', [
            'judul' => 'Contoh Arsip Pengujian',
            'status_publikasi' => 'dipublikasikan',
        ]);
    }

    public function test_admin_can_reject_student_submission(): void
    {
        $mahasiswa = User::factory()->create([
            'role' => 'mahasiswa',
        ]);

        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $mataKuliah = $this->buatMataKuliah();
        $kategori = $this->buatKategori('soal');

        $submitResponse = $this->actingAs($mahasiswa)->post(
            '/mahasiswa/pengajuan-arsip',
            $this->dataUnggahan($mataKuliah, $kategori)
        );

        $submitResponse->assertCreated();

        $pengajuanId = $submitResponse->json('data.id');

        $response = $this->actingAs($admin)->postJson(
            "/admin/pengajuan-arsip/{$pengajuanId}/reject",
            [
                'catatan_verifikasi' => 'Dokumen tidak sesuai ketentuan.',
            ]
        );

        $response->assertOk();

        $this->assertDatabaseHas('pengajuan_arsip', [
            'id' => $pengajuanId,
            'status' => 'ditolak',
            'catatan_verifikasi' => 'Dokumen tidak sesuai ketentuan.',
            'verifikator_id' => $admin->id,
        ]);
    }

    public function test_non_admin_cannot_access_pending_submissions(): void
    {
        $dosen = User::factory()->create([
            'role' => 'dosen',
        ]);

        $response = $this->actingAs($dosen)->getJson(
            '/admin/pengajuan-arsip'
        );

        $response->assertForbidden();
    }

    public function test_public_archive_list_can_be_accessed_by_authenticated_user(): void
    {
        $mahasiswa = User::factory()->create([
            'role' => 'mahasiswa',
        ]);

        $response = $this->actingAs($mahasiswa)->getJson('/arsip');

        $response->assertOk()
            ->assertJsonStructure([
                'message',
                'data',
            ]);
    }
}
