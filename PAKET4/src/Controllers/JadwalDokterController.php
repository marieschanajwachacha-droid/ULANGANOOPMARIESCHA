<?php
namespace App\Controllers;

use App\Models\Dokter;
use App\Models\JadwalDokter;

class JadwalDokterController
{
    private JadwalDokter $jadwalModel;
    private Dokter $dokterModel;
    private array $hari = [
        'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'
    ];

    public function __construct(JadwalDokter $jadwalModel, Dokter $dokterModel)
    {
        $this->jadwalModel = $jadwalModel;
        $this->dokterModel = $dokterModel;
    }

    private function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }

    private function requirePost(): void
    {
        requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('Metode tidak diizinkan.');
        }
        verifyCsrfToken((string) ($_POST['csrf_token'] ?? ''));
    }

    private function getSchedule(int $id): array
    {
        $jadwal = $this->jadwalModel->getById($id);
        if ($id <= 0 || !$jadwal) {
            setFlash('danger', 'Jadwal dokter tidak ditemukan.');
            $this->redirect('index.php?module=jadwaldokter&action=index');
        }
        return $jadwal;
    }

    public function index(): void
    {
        requireLogin();
        $jadwal = $this->jadwalModel->getAll();
        $statistik = $this->jadwalModel->getStatistics();
        require VIEW_PATH . 'JadwalDokter/index.php';
    }

    public function create(): void
    {
        requireLogin();
        $dokter = $this->dokterModel->getAll();
        $hari = $this->hari;
        require VIEW_PATH . 'JadwalDokter/create.php';
    }

    public function store(): void
    {
        $this->requirePost();
        $iddokter = filter_var($_POST['iddokter'] ?? null, FILTER_VALIDATE_INT);
        $hari = $_POST['haripraktik'] ?? [];
        $mulai = $_POST['jam_mulai'] ?? [];
        $selesai = $_POST['jam_selesai'] ?? [];
        $url = 'index.php?module=jadwaldokter&action=create';

        if (
            $iddokter === false || $iddokter <= 0 ||
            !is_array($hari) || !is_array($mulai) || !is_array($selesai) ||
            count($hari) === 0 || count($hari) !== count($mulai) ||
            count($hari) !== count($selesai)
        ) {
            setFlash('danger', 'Lengkapi dokter dan jadwal praktik.');
            $this->redirect($url);
        }

        $jadwal = [];
        foreach ($hari as $index => $namaHari) {
            $waktuMulai = (string) ($mulai[$index] ?? '');
            $waktuSelesai = (string) ($selesai[$index] ?? '');
            if (
                !in_array($namaHari, $this->hari, true) ||
                !preg_match('/^\d{2}:\d{2}$/', $waktuMulai) ||
                !preg_match('/^\d{2}:\d{2}$/', $waktuSelesai) ||
                $waktuSelesai <= $waktuMulai
            ) {
                setFlash('danger', 'Periksa kembali hari dan jam praktik.');
                $this->redirect($url);
            }
            $jadwal[] = [
                'hari' => $namaHari,
                'mulai' => $waktuMulai,
                'selesai' => $waktuSelesai,
            ];
        }

        try {
            if (!$this->jadwalModel->createMany((int) $iddokter, $jadwal)) {
                throw new \RuntimeException('Jadwal gagal disimpan.');
            }
            setFlash('success', 'Jadwal praktik berhasil ditambahkan.');
            $this->redirect('index.php?module=jadwaldokter&action=index');
        } catch (\Throwable $e) {
            error_log('JadwalDokterController::store - ' . $e->getMessage());
            setFlash('danger', $e->getMessage());
            $this->redirect($url);
        }
    }

    public function show(): void
    {
        requireLogin();
        $jadwal = $this->getSchedule((int) ($_GET['id'] ?? 0));
        require VIEW_PATH . 'JadwalDokter/show.php';
    }

    public function edit(): void
    {
        requireLogin();
        $jadwal = $this->getSchedule((int) ($_GET['id'] ?? 0));
        $dokter = $this->dokterModel->getAll();
        $hari = $this->hari;
        require VIEW_PATH . 'JadwalDokter/edit.php';
    }

    public function update(): void
    {
        $this->requirePost();
        $idjadwal = (int) ($_POST['idjadwal'] ?? 0);
        $iddokter = (int) ($_POST['iddokter'] ?? 0);
        $namaHari = (string) ($_POST['haripraktik'] ?? '');
        $mulai = (string) ($_POST['jam_mulai'] ?? '');
        $selesai = (string) ($_POST['jam_selesai'] ?? '');
        $url = 'index.php?module=jadwaldokter&action=edit&id=' . $idjadwal;

        if (
            $idjadwal <= 0 || $iddokter <= 0 ||
            !in_array($namaHari, $this->hari, true) ||
            !preg_match('/^\d{2}:\d{2}$/', $mulai) ||
            !preg_match('/^\d{2}:\d{2}$/', $selesai) ||
            $selesai <= $mulai
        ) {
            setFlash('danger', 'Data jadwal tidak valid.');
            $this->redirect($url);
        }

        try {
            if (!$this->jadwalModel->update($idjadwal, $iddokter, $namaHari, $mulai, $selesai)) {
                throw new \RuntimeException('Jadwal gagal diperbarui.');
            }
            setFlash('success', 'Jadwal praktik berhasil diperbarui.');
        } catch (\Throwable $e) {
            error_log('JadwalDokterController::update - ' . $e->getMessage());
            setFlash('danger', $e->getMessage());
            $this->redirect($url);
        }
        $this->redirect('index.php?module=jadwaldokter&action=show&id=' . $idjadwal);
    }

    public function delete(): void
    {
        $this->requirePost();
        $idjadwal = (int) ($_POST['idjadwal'] ?? 0);
        if ($idjadwal <= 0 || !$this->jadwalModel->getById($idjadwal)) {
            setFlash('danger', 'Jadwal dokter tidak ditemukan.');
        } elseif ($this->jadwalModel->delete($idjadwal)) {
            setFlash('success', 'Jadwal praktik berhasil dihapus.');
        } else {
            setFlash('danger', 'Jadwal praktik gagal dihapus.');
        }
        $this->redirect('index.php?module=jadwaldokter&action=index');
    }
}