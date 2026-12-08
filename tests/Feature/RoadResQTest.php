<?php

namespace Tests\Feature;

use App\Models\EmailNotificationLog;
use App\Models\Report;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RoadResQTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('photos');
        Mail::fake();
        $this->seed(DatabaseSeeder::class);
    }

    private function user(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    private function jpeg(string $name = 'a.jpg', int $kb = 100): UploadedFile
    {
        return UploadedFile::fake()->image($name, 200, 200)->size($kb);
    }

    private function createReport(): Report
    {
        $infra = \App\Models\InfrastructureCategory::where('name', 'Jalan')->first();
        $this->actingAs($this->user('warga@roadresq.test'))->post('/saya/laporan', [
            'infrastructure_category_id' => $infra->id,
            'damage_category_id' => $infra->damageCategories()->first()->id,
            'title' => 'Jalan rusak uji',
            'description' => 'Deskripsi uji',
            'urgency' => 'sedang',
            'latitude' => '-5.4',
            'longitude' => '105.26',
            'photos' => [$this->jpeg()],
        ])->assertRedirect();

        return Report::latest('id')->first();
    }

    public function test_laporan_baru_tidak_tampil_di_publik_sebelum_diverifikasi(): void
    {
        $report = $this->createReport();
        $this->assertSame('menunggu_verifikasi', $report->status);
        auth()->logout();
        $this->get('/laporan/'.$report->id)->assertNotFound();
        $this->get('/laporan')->assertDontSee('Jalan rusak uji');
    }

    public function test_validasi_foto_format_ukuran_dan_jumlah(): void
    {
        $infra = \App\Models\InfrastructureCategory::first();
        $base = [
            'infrastructure_category_id' => $infra->id, 'damage_category_id' => $infra->damageCategories()->first()->id,
            'title' => 'x', 'description' => 'y', 'urgency' => 'rendah', 'latitude' => 0, 'longitude' => 0,
        ];
        $warga = $this->user('warga@roadresq.test');

        $this->actingAs($warga)->post('/saya/laporan', $base + ['photos' => [UploadedFile::fake()->image('a.png')]])->assertSessionHasErrors('photos.0');
        $this->actingAs($warga)->post('/saya/laporan', $base + ['photos' => [$this->jpeg('b.jpg', 1500)]])->assertSessionHasErrors('photos.0');
        $sixteen = array_map(fn ($i) => $this->jpeg("f{$i}.jpg", 10), range(1, 16));
        $this->actingAs($warga)->post('/saya/laporan', $base + ['photos' => $sixteen])->assertSessionHasErrors('photos');
        $this->actingAs($warga)->post('/saya/laporan', ['latitude' => 100] + $base + ['photos' => [$this->jpeg()]])->assertSessionHasErrors('latitude');
    }

    public function test_pengawas_tidak_bisa_membuka_laporan_yang_tidak_ditugaskan(): void
    {
        $report = $this->createReport();
        $p3 = $this->user('pengawas3@roadresq.test');
        $this->actingAs($p3)->get('/pengawas/laporan/'.$report->id)->assertNotFound();
        $this->actingAs($p3)->post('/pengawas/laporan/'.$report->id.'/verifikasi')->assertNotFound();
        $this->actingAs($p3)->get('/pengawas/laporan')->assertDontSee('Jalan rusak uji');
    }

    public function test_dinas_menugaskan_beberapa_pengawas_dan_email_tercatat(): void
    {
        $report = $this->createReport();
        $ids = [$this->user('pengawas1@roadresq.test')->id, $this->user('pengawas2@roadresq.test')->id];
        $this->actingAs($this->user('dinas@roadresq.test'))->post("/dinas/laporan/{$report->id}/tugaskan", ['supervisor_ids' => $ids])->assertRedirect();

        $this->assertSame(2, $report->activeAssignments()->count());
        $this->assertSame(2, EmailNotificationLog::where('report_id', $report->id)->where('event_type', 'assignment_created')->count());
        $this->actingAs($this->user('pengawas2@roadresq.test'))->get('/pengawas/laporan/'.$report->id)->assertOk();
    }

    public function test_alur_status_lengkap_dan_selesai_wajib_foto(): void
    {
        $report = $this->createReport();
        $p1 = $this->user('pengawas1@roadresq.test');
        $this->actingAs($this->user('dinas@roadresq.test'))->post("/dinas/laporan/{$report->id}/tugaskan", ['supervisor_ids' => [$p1->id]]);

        $this->actingAs($p1)->post("/pengawas/laporan/{$report->id}/verifikasi")->assertSessionHasNoErrors();
        $this->get('/laporan/'.$report->id)->assertOk(); // sudah publik
        $this->actingAs($p1)->post("/pengawas/laporan/{$report->id}/status", ['status' => 'dalam_penanganan'])->assertSessionHasNoErrors();
        $this->actingAs($p1)->post("/pengawas/laporan/{$report->id}/status", ['status' => 'selesai'])->assertSessionHasErrors('status');

        $this->actingAs($p1)->post("/pengawas/laporan/{$report->id}/foto-selesai", ['photos' => [$this->jpeg('done.jpg')]])->assertSessionHasNoErrors();
        $this->actingAs($p1)->post("/pengawas/laporan/{$report->id}/status", ['status' => 'selesai'])->assertSessionHasNoErrors();

        $report->refresh();
        $this->assertSame('selesai', $report->status);
        $this->assertSame(4, $report->statusHistories()->count());
        $this->assertSame(3, $report->reporter->appNotifications()->where('report_id', $report->id)->count());
    }

    public function test_tolak_dan_ubah_urgensi_wajib_alasan(): void
    {
        $report = $this->createReport();
        $p1 = $this->user('pengawas1@roadresq.test');
        $this->actingAs($this->user('dinas@roadresq.test'))->post("/dinas/laporan/{$report->id}/tugaskan", ['supervisor_ids' => [$p1->id]]);

        $this->actingAs($p1)->post("/pengawas/laporan/{$report->id}/urgensi", ['urgency' => 'tinggi'])->assertSessionHasErrors('reason');
        $this->actingAs($p1)->post("/pengawas/laporan/{$report->id}/urgensi", ['urgency' => 'tinggi', 'reason' => 'Lubang dalam'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('report_priority_histories', ['report_id' => $report->id, 'old_urgency' => 'sedang', 'new_urgency' => 'tinggi']);

        $this->actingAs($p1)->post("/pengawas/laporan/{$report->id}/tolak", [])->assertSessionHasErrors('reason');
        $this->actingAs($p1)->post("/pengawas/laporan/{$report->id}/tolak", ['reason' => 'Lokasi di luar wilayah'])->assertSessionHasNoErrors();
        $this->assertSame('ditolak', $report->fresh()->status);
    }

    public function test_pelapor_bisa_membatalkan_hanya_sebelum_verifikasi(): void
    {
        $report = $this->createReport();
        $this->actingAs($this->user('warga@roadresq.test'))->post("/saya/laporan/{$report->id}/batal")->assertRedirect();
        $this->assertSame('dibatalkan', $report->fresh()->status);
        $this->actingAs($this->user('warga@roadresq.test'))->post("/saya/laporan/{$report->id}/batal")->assertSessionHasErrors('status');
    }

    public function test_hak_akses_role_dibatasi(): void
    {
        $report = $this->createReport();
        $admin = $this->user('admin@roadresq.test');
        $this->actingAs($admin)->post("/pengawas/laporan/{$report->id}/verifikasi")->assertForbidden();
        $this->actingAs($admin)->post("/dinas/laporan/{$report->id}/tugaskan", ['supervisor_ids' => [1]])->assertForbidden();
        $this->actingAs($admin)->get('/dinas/laporan/ekspor/xlsx')->assertForbidden();
        $this->actingAs($this->user('dinas@roadresq.test'))->post("/pengawas/laporan/{$report->id}/status", ['status' => 'dalam_penanganan'])->assertForbidden();
        $this->actingAs($this->user('warga@roadresq.test'))->get('/admin/pengguna')->assertForbidden();
    }

    public function test_arsip_menyembunyikan_dari_publik_dan_bisa_dipulihkan(): void
    {
        $published = Report::where('status', 'diverifikasi')->first();
        $admin = $this->user('admin@roadresq.test');
        $this->get('/laporan/'.$published->id)->assertOk();

        $this->actingAs($admin)->post("/admin/arsip/{$published->id}/arsipkan", ['reason' => 'Duplikat'])->assertRedirect();
        auth()->logout();
        $this->get('/laporan/'.$published->id)->assertNotFound();

        $this->actingAs($admin)->post("/admin/arsip/{$published->id}/pulihkan")->assertRedirect();
        $this->assertSame('diverifikasi', $published->fresh()->status);
        $this->assertSame(2, $published->archiveHistories()->count());
    }

    public function test_ekspor_pengawas_hanya_berisi_laporan_yang_ditugaskan(): void
    {
        $p2 = $this->user('pengawas2@roadresq.test');
        $res = $this->actingAs($p2)->get('/pengawas/laporan/ekspor/xlsx');
        $res->assertOk();
        $file = tempnam(sys_get_temp_dir(), 'x').'.xlsx';
        file_put_contents($file, $res->streamedContent());
        $rows = \PhpOffice\PhpSpreadsheet\IOFactory::load($file)->getActiveSheet()->toArray();
        $codes = collect($rows)->pluck(1)->filter(fn ($v) => str_starts_with((string) $v, 'RRQ-'))->values();
        $expected = Report::assignedTo($p2->id)->pluck('code');
        $this->assertEquals($expected->sort()->values(), $codes->sort()->values());

        $this->actingAs($this->user('dinas@roadresq.test'))->get('/dinas/laporan/ekspor/pdf')->assertOk()->assertHeader('content-type', 'application/pdf');
    }
}
