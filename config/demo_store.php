<?php
/**
 * Dummy Data Store & Query Adapter for Guest Demo Mode.
 * Allows Guest users to explore all SIMPONI-BPS screens without a live MySQL server.
 */

class SimponiDemoResult
{
    /** @var array<int, array<string, mixed>> */
    private array $rows;
    private int $cursor = 0;

    public function __construct(array $rows)
    {
        $this->rows = array_values($rows);
    }

    public function fetchAssoc(): ?array
    {
        if (!isset($this->rows[$this->cursor])) {
            return null;
        }
        return $this->rows[$this->cursor++];
    }

    public function numRows(): int
    {
        return count($this->rows);
    }
}

function simponi_demo_dataset(): array
{
    $kegiatan = [
        [
            'id' => 1,
            'kode' => '054.01.GG',
            'nama_kegiatan' => 'Program Penyediaan dan Pelayanan Informasi Statistik',
            'level' => 'program',
            'parent_id' => null,
            'revisi_dipa' => 150000000,
            'rencana_revisi' => 138000000,
            'pagu_tersedia' => 150000000,
            'selisih' => 12000000,
            'efisiensi' => 8.00,
            'volume_realisasi' => 0,
            'nominal_realisasi' => 86500000,
            'satuan_rka' => '-',
        ],
        [
            'id' => 2,
            'kode' => '2903',
            'nama_kegiatan' => 'Pengumpulan Data Statistik Sosial & Ekonomi',
            'level' => 'kegiatan',
            'parent_id' => 1,
            'revisi_dipa' => 95000000,
            'rencana_revisi' => 88000000,
            'pagu_tersedia' => 95000000,
            'selisih' => 7000000,
            'efisiensi' => 7.37,
            'volume_realisasi' => 0,
            'nominal_realisasi' => 61500000,
            'satuan_rka' => '-',
        ],
        [
            'id' => 3,
            'kode' => '2903.BMA',
            'nama_kegiatan' => 'Data dan Informasi Publik (Kepulauan Seribu)',
            'level' => 'kro',
            'parent_id' => 2,
            'revisi_dipa' => 65000000,
            'rencana_revisi' => 59000000,
            'pagu_tersedia' => 65000000,
            'selisih' => 6000000,
            'efisiensi' => 9.23,
            'volume_realisasi' => 0,
            'nominal_realisasi' => 47500000,
            'satuan_rka' => '-',
        ],
        [
            'id' => 4,
            'kode' => '2903.BMA.001',
            'nama_kegiatan' => 'Rincian Operasional Pendataan Lapangan',
            'level' => 'ro',
            'parent_id' => 3,
            'revisi_dipa' => 45000000,
            'rencana_revisi' => 40500000,
            'pagu_tersedia' => 45000000,
            'selisih' => 4500000,
            'efisiensi' => 10.00,
            'volume_realisasi' => 0,
            'nominal_realisasi' => 35500000,
            'satuan_rka' => '-',
        ],
        [
            'id' => 5,
            'kode' => '051',
            'nama_kegiatan' => 'Komponen Pelaksanaan Pendataan & Honorarium',
            'level' => 'komponen',
            'parent_id' => 4,
            'revisi_dipa' => 35000000,
            'rencana_revisi' => 31000000,
            'pagu_tersedia' => 35000000,
            'selisih' => 4000000,
            'efisiensi' => 11.43,
            'volume_realisasi' => 0,
            'nominal_realisasi' => 28750000,
            'satuan_rka' => '-',
        ],
        [
            'id' => 6,
            'kode' => '521213',
            'nama_kegiatan' => 'Honor Output Kegiatan Petugas Lapangan',
            'level' => 'detail',
            'parent_id' => 5,
            'revisi_dipa' => 20000000,
            'rencana_revisi' => 16500000,
            'pagu_tersedia' => 20000000,
            'selisih' => 3500000,
            'efisiensi' => 17.50,
            'volume_realisasi' => 18,
            'nominal_realisasi' => 18000000,
            'satuan_rka' => 'OK',
        ],
        [
            'id' => 7,
            'kode' => '521211',
            'nama_kegiatan' => 'Belanja Bahan & ATK Operasional',
            'level' => 'detail',
            'parent_id' => 5,
            'revisi_dipa' => 10000000,
            'rencana_revisi' => 8000000,
            'pagu_tersedia' => 10000000,
            'selisih' => 2000000,
            'efisiensi' => 20.00,
            'volume_realisasi' => 75,
            'nominal_realisasi' => 7500000,
            'satuan_rka' => 'Paket',
        ],
        [
            'id' => 8,
            'kode' => '524111',
            'nama_kegiatan' => 'Perjalanan Dinas Monitoring Pulau',
            'level' => 'detail',
            'parent_id' => 5,
            'revisi_dipa' => 5000000,
            'rencana_revisi' => 4800000,
            'pagu_tersedia' => 5000000,
            'selisih' => 200000,
            'efisiensi' => 4.00,
            'volume_realisasi' => 5,
            'nominal_realisasi' => 3250000,
            'satuan_rka' => 'OT',
        ],
        [
            'id' => 9,
            'kode' => '052',
            'nama_kegiatan' => 'Komponen Pengolahan & Diseminasi',
            'level' => 'komponen',
            'parent_id' => 4,
            'revisi_dipa' => 10000000,
            'rencana_revisi' => 9500000,
            'pagu_tersedia' => 10000000,
            'selisih' => 500000,
            'efisiensi' => 5.00,
            'volume_realisasi' => 0,
            'nominal_realisasi' => 6750000,
            'satuan_rka' => '-',
        ],
        [
            'id' => 10,
            'kode' => '521811',
            'nama_kegiatan' => 'Cetak Kuesioner & Dokumen Survei',
            'level' => 'detail',
            'parent_id' => 9,
            'revisi_dipa' => 10000000,
            'rencana_revisi' => 7800000,
            'pagu_tersedia' => 10000000,
            'selisih' => 2200000,
            'efisiensi' => 22.00,
            'volume_realisasi' => 45,
            'nominal_realisasi' => 5200000,
            'satuan_rka' => 'Rim',
        ],
    ];

    $perencanaan = [
        [
            'id' => 105,
            'kegiatan_id' => 6,
            'volume' => 18,
            'satuan' => 'OK',
            'harga' => 1000000,
            'bulan' => 'Mei',
            'status' => 'approved',
            'created_at' => '2026-05-12 09:15:00',
            'approved_at' => '2026-05-13 10:20:00',
        ],
        [
            'id' => 104,
            'kegiatan_id' => 7,
            'volume' => 10,
            'satuan' => 'Paket',
            'harga' => 750000,
            'bulan' => 'April',
            'status' => 'approved',
            'created_at' => '2026-04-08 14:05:00',
            'approved_at' => '2026-04-09 08:45:00',
        ],
        [
            'id' => 103,
            'kegiatan_id' => 10,
            'volume' => 50,
            'satuan' => 'Rim',
            'harga' => 120000,
            'bulan' => 'Juni',
            'status' => 'pending',
            'created_at' => '2026-06-02 11:30:00',
            'approved_at' => null,
        ],
        [
            'id' => 102,
            'kegiatan_id' => 8,
            'volume' => 5,
            'satuan' => 'OT',
            'harga' => 650000,
            'bulan' => 'Maret',
            'status' => 'approved',
            'created_at' => '2026-03-18 10:00:00',
            'approved_at' => '2026-03-19 13:10:00',
        ],
        [
            'id' => 101,
            'kegiatan_id' => 8,
            'volume' => 8,
            'satuan' => 'OT',
            'harga' => 750000,
            'bulan' => 'Februari',
            'status' => 'rejected',
            'created_at' => '2026-02-10 16:00:00',
            'approved_at' => null,
        ],
    ];

    $realisasi = [
        ['id' => 1, 'kegiatan_id' => 1, 'volume_realisasi' => 0, 'nominal_realisasi' => 33950000],
        ['id' => 2, 'kegiatan_id' => 2, 'volume_realisasi' => 0, 'nominal_realisasi' => 33950000],
        ['id' => 3, 'kegiatan_id' => 3, 'volume_realisasi' => 0, 'nominal_realisasi' => 33950000],
        ['id' => 4, 'kegiatan_id' => 4, 'volume_realisasi' => 0, 'nominal_realisasi' => 33950000],
        ['id' => 5, 'kegiatan_id' => 5, 'volume_realisasi' => 0, 'nominal_realisasi' => 28750000],
        ['id' => 6, 'kegiatan_id' => 6, 'volume_realisasi' => 18, 'nominal_realisasi' => 18000000],
        ['id' => 7, 'kegiatan_id' => 7, 'volume_realisasi' => 75, 'nominal_realisasi' => 7500000],
        ['id' => 8, 'kegiatan_id' => 8, 'volume_realisasi' => 5, 'nominal_realisasi' => 3250000],
        ['id' => 9, 'kegiatan_id' => 9, 'volume_realisasi' => 0, 'nominal_realisasi' => 5200000],
        ['id' => 10, 'kegiatan_id' => 10, 'volume_realisasi' => 45, 'nominal_realisasi' => 5200000],
    ];

    $transaksi = [
        ['id' => 1, 'kegiatan_id' => 6, 'tanggal' => '2026-05-20', 'uraian' => 'Honor Pencacah Survei SosEk Tahap 1', 'volume' => 10, 'harga' => 1000000],
        ['id' => 2, 'kegiatan_id' => 6, 'tanggal' => '2026-05-28', 'uraian' => 'Honor Pencacah Survei SosEk Tahap 2', 'volume' => 8, 'harga' => 1000000],
        ['id' => 3, 'kegiatan_id' => 7, 'tanggal' => '2026-04-15', 'uraian' => 'Pengadaan Kertas A4, Toner & Map Arsip', 'volume' => 50, 'harga' => 100000],
        ['id' => 4, 'kegiatan_id' => 7, 'tanggal' => '2026-04-27', 'uraian' => 'ATK Pendataan Lapangan Pulau Pramuka', 'volume' => 25, 'harga' => 100000],
        ['id' => 5, 'kegiatan_id' => 8, 'tanggal' => '2026-03-22', 'uraian' => 'Transport & Penginapan Supervisi Pulau Kelapa', 'volume' => 5, 'harga' => 650000],
        ['id' => 6, 'kegiatan_id' => 10, 'tanggal' => '2026-05-11', 'uraian' => 'Cetak Kuesioner Lapangan Semester 1', 'volume' => 45, 'harga' => 115555],
    ];

    return compact('kegiatan', 'perencanaan', 'realisasi', 'transaksi');
}

function simponi_demo_query(string $sql): SimponiDemoResult
{
    $db = simponi_demo_dataset();
    $norm = trim(preg_replace('/\s+/', ' ', $sql));

    // Index kegiatan by id for joins
    $kegById = [];
    foreach ($db['kegiatan'] as $k) {
        $kegById[$k['id']] = $k;
    }

    // 1. Perencanaan status counts
    if (preg_match("/SELECT COUNT\(\*\) as total FROM perencanaan WHERE status='(\w+)'/i", $norm, $m)) {
        $status = strtolower($m[1]);
        $count = count(array_filter($db['perencanaan'], fn($r) => $r['status'] === $status));
        return new SimponiDemoResult([['total' => $count]]);
    }

    // 2. Total counts
    if (stripos($norm, 'SELECT COUNT(*) as total FROM kegiatan') !== false) {
        return new SimponiDemoResult([['total' => count($db['kegiatan'])]]);
    }
    if (stripos($norm, 'SELECT COUNT(*) as total FROM perencanaan') !== false) {
        return new SimponiDemoResult([['total' => count($db['perencanaan'])]]);
    }

    // 3. Dashboard sums
    if (stripos($norm, 'SELECT SUM(nominal_realisasi) as total FROM kegiatan') !== false) {
        $sum = array_sum(array_map(fn($k) => $k['level'] === 'detail' ? $k['nominal_realisasi'] : 0, $db['kegiatan']));
        return new SimponiDemoResult([['total' => $sum]]);
    }
    if (stripos($norm, 'SELECT SUM(pagu_tersedia) as total FROM kegiatan') !== false) {
        $sum = array_sum(array_map(fn($k) => $k['level'] === 'detail' ? $k['pagu_tersedia'] : 0, $db['kegiatan']));
        return new SimponiDemoResult([['total' => $sum]]);
    }

    // 4. Dashboard chart data
    if (stripos($norm, 'SELECT nama_kegiatan, pagu_tersedia FROM kegiatan') !== false) {
        $rows = array_values(array_filter($db['kegiatan'], fn($k) => $k['level'] === 'detail'));
        $rows = array_slice($rows, 0, 8);
        return new SimponiDemoResult($rows);
    }

    // 5. Monitoring efisiensi
    if (stripos($norm, 'SELECT nama_kegiatan, revisi_dipa, rencana_revisi, efisiensi FROM kegiatan') !== false) {
        $rows = array_values(array_filter($db['kegiatan'], fn($k) => $k['level'] === 'detail'));
        usort($rows, fn($a, $b) => $b['efisiensi'] <=> $a['efisiensi']);
        return new SimponiDemoResult(array_slice($rows, 0, 5));
    }

    // 6. Perencanaan joined with kegiatan (dashboard latest, perencanaan.php, approve.php, laporan.php, export_pdf.php, realisasi_tambah.php)
    if (stripos($norm, 'FROM perencanaan p LEFT JOIN kegiatan k') !== false) {
        $joined = [];
        foreach ($db['perencanaan'] as $p) {
            $k = $kegById[$p['kegiatan_id']] ?? ['nama_kegiatan' => '-', 'kode' => '-'];
            $p['nama_kegiatan'] = $k['nama_kegiatan'];
            $p['kode'] = $k['kode'];
            $joined[] = $p;
        }
        if (preg_match("/WHERE p\.id = '?(\d+)'?/i", $norm, $m)) {
            $id = (int)$m[1];
            $joined = array_values(array_filter($joined, fn($r) => $r['id'] === $id));
        } elseif (stripos($norm, 'LIMIT 5') !== false) {
            $joined = array_slice($joined, 0, 5);
        }
        return new SimponiDemoResult($joined);
    }

    // 7. Tree view kegiatan
    if (stripos($norm, 'SELECT * FROM kegiatan WHERE parent_id IS NULL') !== false) {
        $rows = array_values(array_filter($db['kegiatan'], fn($k) => $k['parent_id'] === null));
        return new SimponiDemoResult($rows);
    }
    if (preg_match("/SELECT \* FROM kegiatan WHERE parent_id = '?(\d+)'?/i", $norm, $m)) {
        $pid = (int)$m[1];
        $rows = array_values(array_filter($db['kegiatan'], fn($k) => (int)$k['parent_id'] === $pid));
        return new SimponiDemoResult($rows);
    }

    // 8. Realisasi sum for kegiatan.php tree
    if (preg_match("/SELECT SUM\(nominal_realisasi\) as total_real, SUM\(volume_realisasi\) as volume_real FROM realisasi WHERE kegiatan_id = '?(\d+)'?/i", $norm, $m)) {
        $kid = (int)$m[1];
        $totalReal = 0;
        $volReal = 0;
        foreach ($db['realisasi'] as $r) {
            if ($r['kegiatan_id'] === $kid) {
                $totalReal += $r['nominal_realisasi'];
                $volReal += $r['volume_realisasi'];
            }
        }
        return new SimponiDemoResult([['total_real' => $totalReal, 'volume_real' => $volReal]]);
    }

    // 9. Realisasi page (realisasi.php)
    if (stripos($norm, 'FROM kegiatan k LEFT JOIN realisasi r') !== false) {
        $rows = [];
        foreach ($db['kegiatan'] as $k) {
            if ($k['level'] !== 'detail') {
                continue;
            }
            $sum = 0;
            foreach ($db['realisasi'] as $r) {
                if ($r['kegiatan_id'] === $k['id']) {
                    $sum += $r['nominal_realisasi'];
                }
            }
            $k['total_realisasi'] = $sum;
            $rows[] = $k;
        }
        return new SimponiDemoResult($rows);
    }

    // 10. Approved perencanaan lookup for realisasi.php
    if (preg_match("/SELECT \* FROM perencanaan WHERE kegiatan_id='?(\d+)'? AND status='approved'/i", $norm, $m)) {
        $kid = (int)$m[1];
        $rows = array_values(array_filter($db['perencanaan'], fn($p) => $p['kegiatan_id'] === $kid && $p['status'] === 'approved'));
        return new SimponiDemoResult(array_slice($rows, 0, 1));
    }

    // 11. Single kegiatan lookup (realisasi_detail.php, detail_kegiatan.php)
    if (preg_match("/SELECT \* FROM kegiatan WHERE id='?(\d+)'?/i", $norm, $m)) {
        $id = (int)$m[1];
        $rows = isset($kegById[$id]) ? [$kegById[$id]] : [];
        return new SimponiDemoResult($rows);
    }

    // 12. Kegiatan detail list (perencanaan_tambah.php)
    if (stripos($norm, "SELECT * FROM kegiatan WHERE level='detail'") !== false) {
        $rows = array_values(array_filter($db['kegiatan'], fn($k) => $k['level'] === 'detail'));
        usort($rows, fn($a, $b) => strcmp($a['nama_kegiatan'], $b['nama_kegiatan']));
        return new SimponiDemoResult($rows);
    }

    // 13. Transaksi lookup (realisasi_detail.php)
    if (preg_match("/SELECT \* FROM transaksi WHERE kegiatan_id='?(\d+)'?/i", $norm, $m)) {
        $kid = (int)$m[1];
        $rows = array_values(array_filter($db['transaksi'], fn($t) => $t['kegiatan_id'] === $kid));
        usort($rows, fn($a, $b) => $b['id'] <=> $a['id']);
        return new SimponiDemoResult($rows);
    }

    return new SimponiDemoResult([]);
}
