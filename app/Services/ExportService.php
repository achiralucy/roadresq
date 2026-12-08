<?php

namespace App\Services;

use App\Models\InfrastructureCategory;
use App\Models\Report;
use App\Models\SystemConfiguration;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ExportService
{
    /** Ubah filter jadi teks yang bisa dibaca, dicetak di file ekspor. */
    public function describeFilters(array $f): array
    {
        $out = [];
        if (! empty($f['q'])) {
            $out['Kata kunci'] = $f['q'];
        }
        if (! empty($f['status'])) {
            $out['Status'] = Report::STATUSES[$f['status']] ?? $f['status'];
        }
        if (! empty($f['urgency'])) {
            $out['Urgensi'] = Report::URGENCIES[$f['urgency']] ?? $f['urgency'];
        }
        if (! empty($f['category'])) {
            $out['Kategori'] = InfrastructureCategory::find($f['category'])?->name ?? '-';
        }
        if (! empty($f['from']) || ! empty($f['to'])) {
            $out['Periode'] = ($f['from'] ?? '...').' s.d. '.($f['to'] ?? '...');
        }

        return $out ?: ['Filter' => 'Tanpa filter (semua data dalam cakupan)'];
    }

    public function download(string $format, Collection $reports, array $filters, string $title, bool $withAssignees = false)
    {
        $meta = [
            'title' => $title,
            'region' => SystemConfiguration::get('region_name'),
            'generated_at' => now()->format('d-m-Y H:i'),
            'filters' => $this->describeFilters($filters),
            'withAssignees' => $withAssignees,
        ];
        $filename = 'rekap-roadresq-'.now()->format('Ymd-His').'.'.$format;

        if ($format === 'pdf') {
            return Pdf::loadView('exports.pdf', ['reports' => $reports] + $meta)
                ->setPaper('a4', 'landscape')
                ->download($filename);
        }

        return $this->xlsx($reports, $meta, $filename);
    }

    private function xlsx(Collection $reports, array $meta, string $filename)
    {
        $book = new Spreadsheet;
        $sheet = $book->getActiveSheet();
        $sheet->setTitle('Rekap');

        $sheet->setCellValue('A1', 'RoadResQ Web - '.$meta['title']);
        $sheet->setCellValue('A2', 'Wilayah: '.$meta['region']);
        $sheet->setCellValue('A3', 'Dibuat: '.$meta['generated_at']);
        $row = 4;
        foreach ($meta['filters'] as $k => $v) {
            $sheet->setCellValue("A{$row}", "{$k}: {$v}");
            $row++;
        }
        $row++;

        $headers = ['No', 'Nomor Laporan', 'Tanggal', 'Judul', 'Kategori', 'Jenis Kerusakan', 'Urgensi', 'Status', 'Latitude', 'Longitude', 'Alamat'];
        if ($meta['withAssignees']) {
            $headers[] = 'Pengawas Aktif';
        }
        $sheet->fromArray($headers, null, "A{$row}");
        $sheet->getStyle("A{$row}:".$sheet->getHighestColumn().$row)->getFont()->setBold(true);
        $headerRow = $row;

        foreach ($reports->values() as $i => $r) {
            $row++;
            $line = [
                $i + 1, $r->code, $r->created_at->format('d-m-Y'), $r->title, $r->infrastructureCategory->name,
                $r->damageCategory->name, $r->urgencyLabel(), $r->statusLabel(), $r->latitude, $r->longitude, $r->address,
            ];
            if ($meta['withAssignees']) {
                $line[] = $r->activeAssignments->map(fn ($a) => $a->supervisor->name)->join(', ');
            }
            $sheet->fromArray($line, null, "A{$row}");
        }

        foreach (range('A', $sheet->getHighestColumn()) as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        $sheet->setAutoFilter("A{$headerRow}:".$sheet->getHighestColumn().$row);

        return response()->streamDownload(function () use ($book) {
            (new Xlsx($book))->save('php://output');
        }, $filename, ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']);
    }
}
