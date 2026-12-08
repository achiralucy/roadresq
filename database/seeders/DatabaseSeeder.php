<?php

namespace Database\Seeders;

use App\Models\DamageCategory;
use App\Models\InfrastructureCategory;
use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    /**
     * Data awal: kategori dari PRD bagian 7 + akun demo tiap role.
     * Kalau tabel users sudah ada isinya, seeder dilewati supaya data lama tidak dobel saat container restart.
     */
    public function run(): void
    {
        if (User::exists()) {
            $this->command?->info('Data sudah ada, seeder dilewati.');

            return;
        }

        $categories = [
            'Jalan' => ['Berlubang', 'Retak', 'Amblas', 'Permukaan rusak'],
            'Jembatan' => ['Struktur retak', 'Pagar pengaman rusak', 'Lantai jembatan rusak'],
            'Drainase' => ['Tersumbat', 'Saluran retak', 'Saluran rusak', 'Aliran tidak lancar'],
            'Trotoar' => ['Pecah', 'Berlubang', 'Permukaan tidak rata'],
            'Penerangan Jalan Umum' => ['Lampu mati', 'Tiang rusak', 'Instalasi bermasalah'],
            'Fasilitas Umum' => ['Halte rusak', 'Fasilitas publik lain rusak'],
        ];
        foreach ($categories as $name => $damages) {
            $cat = InfrastructureCategory::create(['name' => $name, 'is_active' => true]);
            foreach ($damages as $d) {
                $cat->damageCategories()->create(['name' => $d, 'is_active' => true]);
            }
        }

        $pass = 'password';
        $admin = User::create(['name' => 'Super Admin', 'email' => 'admin@roadresq.test', 'password' => $pass, 'role' => 'admin']);
        $dinas = User::create(['name' => 'Pegawai Dinas', 'email' => 'dinas@roadresq.test', 'password' => $pass, 'role' => 'dinas']);
        $p1 = User::create(['name' => 'Pengawas Satu', 'email' => 'pengawas1@roadresq.test', 'password' => $pass, 'role' => 'pengawas']);
        $p2 = User::create(['name' => 'Pengawas Dua', 'email' => 'pengawas2@roadresq.test', 'password' => $pass, 'role' => 'pengawas']);
        User::create(['name' => 'Pengawas Tiga', 'email' => 'pengawas3@roadresq.test', 'password' => $pass, 'role' => 'pengawas']);
        $warga = User::create(['name' => 'Warga Demo', 'email' => 'warga@roadresq.test', 'password' => $pass, 'role' => 'masyarakat', 'phone' => '080000000000']);

        if (! config('roadresq.seed_demo_reports', true)) {
            return;
        }

        // beberapa laporan contoh supaya demo tidak kosong (koordinat contoh, bukan data lapangan asli)
        $jalan = InfrastructureCategory::where('name', 'Jalan')->first();
        $pju = InfrastructureCategory::where('name', 'Penerangan Jalan Umum')->first();
        $drain = InfrastructureCategory::where('name', 'Drainase')->first();
        $samples = [
            [$jalan, 'Berlubang', 'Contoh: jalan berlubang dekat persimpangan', 'tinggi', 'menunggu_verifikasi', []],
            [$pju, 'Lampu mati', 'Contoh: lampu jalan mati sepanjang 200 meter', 'sedang', 'diverifikasi', [$p1]],
            [$drain, 'Tersumbat', 'Contoh: drainase tersumbat sampah', 'sedang', 'dalam_penanganan', [$p1, $p2]],
        ];

        foreach ($samples as $i => [$cat, $damage, $title, $urg, $status, $assignees]) {
            $report = Report::create([
                'code' => 'RRQ-'.now()->format('Ymd').'-'.str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'reporter_id' => $warga->id,
                'infrastructure_category_id' => $cat->id,
                'damage_category_id' => DamageCategory::where('infrastructure_category_id', $cat->id)->where('name', $damage)->value('id'),
                'title' => $title,
                'description' => 'Laporan contoh yang dibuat otomatis oleh seeder untuk keperluan demo aplikasi.',
                'urgency' => $urg,
                'status' => $status,
                'latitude' => -5.3971 + $i * 0.004,
                'longitude' => 105.2668 + $i * 0.003,
                'address' => 'Alamat contoh '.($i + 1),
                'verified_at' => $status !== 'menunggu_verifikasi' ? now() : null,
            ]);

            $path = "reports/{$report->id}/initial/contoh.jpg";
            Storage::disk('photos')->put($path, $this->sampleJpeg($title));
            $report->images()->create(['uploaded_by' => $warga->id, 'file_path' => $path, 'image_type' => 'initial',
                'mime_type' => 'image/jpeg', 'file_size' => Storage::disk('photos')->size($path), 'uploaded_at' => now()]);

            $report->statusHistories()->create(['actor_id' => $warga->id, 'old_status' => null, 'new_status' => 'menunggu_verifikasi', 'note' => 'Laporan dibuat oleh pelapor.']);
            foreach ($assignees as $sup) {
                $report->assignments()->create(['field_supervisor_id' => $sup->id, 'assigned_by_dinas_id' => $dinas->id, 'assigned_at' => now()]);
            }
            if (in_array($status, ['diverifikasi', 'dalam_penanganan'])) {
                $report->statusHistories()->create(['actor_id' => $p1->id, 'old_status' => 'menunggu_verifikasi', 'new_status' => 'diverifikasi', 'note' => 'Sudah dicek, laporan valid.']);
            }
            if ($status === 'dalam_penanganan') {
                $report->statusHistories()->create(['actor_id' => $p2->id, 'old_status' => 'diverifikasi', 'new_status' => 'dalam_penanganan', 'note' => 'Tim mulai membersihkan saluran.']);
            }
        }
    }

    /** Bikin gambar JPEG sederhana pakai GD, cukup untuk contoh foto. */
    private function sampleJpeg(string $text): string
    {
        $img = imagecreatetruecolor(640, 400);
        imagefill($img, 0, 0, imagecolorallocate($img, 120, 120, 120));
        imagefilledrectangle($img, 0, 300, 640, 400, imagecolorallocate($img, 70, 70, 70));
        imagefilledellipse($img, 320, 250, 220, 80, imagecolorallocate($img, 40, 40, 40));
        imagestring($img, 5, 20, 20, 'FOTO CONTOH - '.$text, imagecolorallocate($img, 255, 255, 255));
        ob_start();
        imagejpeg($img, null, 80);

        return ob_get_clean();
    }
}
