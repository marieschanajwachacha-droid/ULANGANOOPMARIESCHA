<?php
namespace App\Controllers;

use mysqli;
use RuntimeException;

class LaporanController
{
    private mysqli $conn;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    private function requireAccess(): void
    {
        requireLogin();
    }

    private function fetchRows(string $sql, string $types = '', array $params = []): array
    {
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            throw new RuntimeException('Query laporan gagal disiapkan: ' . $this->conn->error);
        }
        if ($types !== '') {
            if ($types === 's' && count($params) === 1) {
                $firstParam = (string) $params[0];
                $stmt->bind_param('s', $firstParam);
            } elseif ($types === 'ss' && count($params) === 2) {
                $firstParam = (string) $params[0];
                $secondParam = (string) $params[1];
                $stmt->bind_param('ss', $firstParam, $secondParam);
            } else {
                $stmt->close();
                throw new \InvalidArgumentException('Parameter query laporan tidak cocok.');
            }
        }
        if (!$stmt->execute()) {
            $error = $stmt->error;
            $stmt->close();
            throw new RuntimeException('Query laporan gagal dijalankan: ' . $error);
        }
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    private function getVisits(string $filter, string $types, array $params): array
    {
        return $this->fetchRows(
            "SELECT k.*, p.namapasien, d.namadokter, u.namauser
             FROM kunjungan k
             LEFT JOIN pasien p ON p.idpasien = k.idpasien
             LEFT JOIN dokter d ON d.iddokter = k.iddokter
             LEFT JOIN user u ON u.iduser = k.iduser
             WHERE {$filter}
             ORDER BY k.tanggalkunjungan DESC, k.idkunjungan DESC",
            $types,
            $params
        );
    }

    private function summarize(array $rows): array
    {
        $summary = [
            'total_kunjungan' => count($rows),
            'total_pendapatan' => 0,
            'kunjungan_lunas' => 0,
        ];
        foreach ($rows as $row) {
            $summary['total_pendapatan'] += (int) ($row['totalkunjungan'] ?? 0);
            if (($row['statuspembayaran'] ?? '') === 'Lunas') {
                $summary['kunjungan_lunas']++;
            }
        }
        return $summary;
    }

    private function validDate(string $value, string $format): bool
    {
        $date = \DateTime::createFromFormat('!' . $format, $value);
        return $date !== false && $date->format($format) === $value;
    }

    private function periodRows(string $start, string $end): array
    {
        return $this->getVisits(
            'k.tanggalkunjungan >= ? AND k.tanggalkunjungan < ?',
            'ss',
            [$start, $end]
        );
    }

    private function namaBulan(int $month): string
    {
        $names = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];
        return $names[$month] ?? '';
    }

    private function medicineReport(int $year): array
    {
        $start = sprintf('%04d-01-01', $year);
        $end = sprintf('%04d-01-01', $year + 1);
        $rows = $this->fetchRows(
            "SELECT o.idobat, o.namaobat, m.namamerk, k.namakategori,
                    SUM(dk.jumlah) AS totaljumlah,
                    COUNT(DISTINCT dk.idkunjungan) AS totaltransaksi,
                    SUM(dk.subtotal) AS totalnilai
             FROM detilkunjungan dk
             INNER JOIN obat o ON o.idobat = dk.idobat
             LEFT JOIN merk m ON m.idmerk = o.idmerk
             LEFT JOIN kategori k ON k.idkategori = o.idkategori
             INNER JOIN kunjungan kj ON kj.idkunjungan = dk.idkunjungan
             WHERE kj.tanggalkunjungan >= ? AND kj.tanggalkunjungan < ?
             GROUP BY o.idobat, o.namaobat, m.namamerk, k.namakategori
             ORDER BY totaljumlah DESC, o.namaobat ASC",
            'ss',
            [$start, $end]
        );
        $summary = [
            'total_jenis_obat' => count($rows),
            'total_pemakaian' => 0,
            'total_transaksi' => 0,
            'total_nilai_obat' => 0,
        ];
        foreach ($rows as $row) {
            $summary['total_pemakaian'] += (int) $row['totaljumlah'];
            $summary['total_transaksi'] += (int) $row['totaltransaksi'];
            $summary['total_nilai_obat'] += (int) $row['totalnilai'];
        }
        return [$rows, $summary];
    }

    private function yearData(int $year): array
    {
        $rows = $this->periodRows(
            sprintf('%04d-01-01', $year),
            sprintf('%04d-01-01', $year + 1)
        );
        $recap = [];
        foreach ($rows as $row) {
            $month = (int) date('n', strtotime((string) $row['tanggalkunjungan']));
            if (!isset($recap[$month])) {
                $recap[$month] = [
                    'jumlahkunjungan' => 0,
                    'totalbiaya' => 0,
                ];
            }
            $recap[$month]['jumlahkunjungan']++;
            $recap[$month]['totalbiaya'] += (int) ($row['totalkunjungan'] ?? 0);
        }
        return [$rows, $this->summarize($rows), $recap];
    }

    public function laporanharian(): void
    {
        $this->requireAccess();
        $tanggal = (string) ($_GET['tanggal'] ?? date('Y-m-d'));
        if (!$this->validDate($tanggal, 'Y-m-d')) {
            $tanggal = date('Y-m-d');
            setFlash('danger', 'Tanggal laporan tidak valid. Tanggal hari ini ditampilkan.');
        }
        $rows = $this->getVisits('k.tanggalkunjungan = ?', 's', [$tanggal]);
        $ringkasan = $this->summarize($rows);
        require VIEW_PATH . 'laporan/laporanharian.php';
    }

    public function cetaklaporanharian(): void
    {
        $this->requireAccess();
        $tanggal = (string) ($_GET['tanggal'] ?? date('Y-m-d'));
        if (!$this->validDate($tanggal, 'Y-m-d')) {
            http_response_code(400);
            exit('Tanggal laporan tidak valid.');
        }
        $rows = $this->getVisits('k.tanggalkunjungan = ?', 's', [$tanggal]);
        $ringkasan = $this->summarize($rows);
        require VIEW_PATH . 'laporan/cetaklaporanharian.php';
    }

    public function laporanbulanan(): void
    {
        $this->requireAccess();
        $bulan = (string) ($_GET['bulan'] ?? date('Y-m'));
        if (!$this->validDate($bulan, 'Y-m')) {
            $bulan = date('Y-m');
            setFlash('danger', 'Bulan laporan tidak valid. Bulan ini ditampilkan.');
        }
        $start = $bulan . '-01';
        $end = date('Y-m-d', strtotime($start . ' +1 month'));
        $rows = $this->periodRows($start, $end);
        $ringkasan = $this->summarize($rows);
        $namaBulan = $this->namaBulan((int) date('n', strtotime($start)));
        require VIEW_PATH . 'laporan/laporanbulanan.php';
    }

    public function cetaklaporanbulanan(): void
    {
        $this->requireAccess();
        $bulan = (string) ($_GET['bulan'] ?? date('Y-m'));
        if (!$this->validDate($bulan, 'Y-m')) {
            http_response_code(400);
            exit('Bulan laporan tidak valid.');
        }
        $start = $bulan . '-01';
        $end = date('Y-m-d', strtotime($start . ' +1 month'));
        $rows = $this->periodRows($start, $end);
        $ringkasan = $this->summarize($rows);
        $namaBulan = $this->namaBulan((int) date('n', strtotime($start)));
        require VIEW_PATH . 'laporan/cetaklaporanbulanan.php';
    }

    public function laporantahunan(): void
    {
        $this->requireAccess();
        $tahun = filter_var($_GET['tahun'] ?? date('Y'), FILTER_VALIDATE_INT);
        if ($tahun === false || $tahun < 2000 || $tahun > 2100) {
            $tahun = (int) date('Y');
            setFlash('danger', 'Tahun laporan tidak valid. Tahun ini ditampilkan.');
        }
        [$rows, $ringkasan, $rekapBulanan] = $this->yearData((int) $tahun);
        require VIEW_PATH . 'laporan/laporantahunan.php';
    }

    public function cetaklaporantahunan(): void
    {
        $this->requireAccess();
        $tahun = filter_var($_GET['tahun'] ?? date('Y'), FILTER_VALIDATE_INT);
        if ($tahun === false || $tahun < 2000 || $tahun > 2100) {
            http_response_code(400);
            exit('Tahun laporan tidak valid.');
        }
        [$rows, $ringkasan, $rekapBulanan] = $this->yearData((int) $tahun);
        require VIEW_PATH . 'laporan/cetaklaporantahunan.php';
    }

    public function laporanobat(): void
    {
        $this->requireAccess();
        $tahun = filter_var($_GET['tahun'] ?? date('Y'), FILTER_VALIDATE_INT);
        if ($tahun === false || $tahun < 2000 || $tahun > 2100) {
            $tahun = (int) date('Y');
            setFlash('danger', 'Tahun laporan tidak valid. Tahun ini ditampilkan.');
        }
        [$rows, $ringkasanObat] = $this->medicineReport((int) $tahun);
        require VIEW_PATH . 'laporan/laporanobat.php';
    }

    public function cetaklaporanobat(): void
    {
        $this->requireAccess();
        $tahun = filter_var($_GET['tahun'] ?? date('Y'), FILTER_VALIDATE_INT);
        if ($tahun === false || $tahun < 2000 || $tahun > 2100) {
            http_response_code(400);
            exit('Tahun laporan tidak valid.');
        }
        [$rows, $ringkasanObat] = $this->medicineReport((int) $tahun);
        require VIEW_PATH . 'laporan/cetaklaporanobat.php';
    }
}