<?php
namespace App\Controllers;
use App\Models\Dokter;
class DokterController
{
    private Dokter $dokterModel;
    private string $uploadDir;
    public function __construct(Dokter $dokterModel)
    {
        $this->dokterModel = $dokterModel;
        $this->uploadDir = BASE_PATH . '/assets/images/dokter/';
    }
    // =====================================================
    // PROTEKSI
    // =====================================================
    private function checkLogin(): void
    {
        requireLogin();
    }
    private function checkPost(): void
    {
        $this->checkLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Metode tidak diizinkan.');
        }
        if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            http_response_code(403);
            exit('Token keamanan tidak valid.');
        }
    }
    // =====================================================
    // REDIRECT DAN FLASH
    // =====================================================
    private function redirect(string $url): void
    {
        header("Location: {$url}");
        exit;
    }
    private function flashRedirect(
        string $message,
        string $type,
        string $url
    ): void {
        setFlash($type, $message);
        $this->redirect($url);
    }
    private function handleError(
        \Throwable $e,
        string $message
    ): void {
        error_log($e->getMessage());
        setFlash('danger', $message);
    }
    // =====================================================
    // VALIDASI DATA DOKTER
    // =====================================================
    private function validasiDokter(
        string $namadokter,
        string $spesialis,
        string $nohp
    ): ?string {
        if ($namadokter === '') {
            return 'Nama dokter wajib diisi.';
        }
        if (mb_strlen($namadokter) > 100) {
            return 'Nama dokter maksimal 100 karakter.';
        }
        if (mb_strlen($spesialis) > 100) {
            return 'Spesialis maksimal 100 karakter.';
        }
        if ($nohp !== '' && mb_strlen($nohp) > 15) {
            return 'Nomor HP maksimal 15 karakter.';
        }
        return null;
    }
    // =====================================================
    // UPLOAD FOTO
    // =====================================================
    private function uploadFoto(): ?string
    {
        if (!isset($_FILES['foto'])) {
            return null;
        }
        $file = $_FILES['foto'];
        if ($file['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new \RuntimeException('Upload foto gagal.');
        }
        if ($file['size'] > 2 * 1024 * 1024) {
            throw new \RuntimeException(
                'Ukuran foto maksimal 2 MB.'
            );
        }
        if (!is_uploaded_file($file['tmp_name'])) {
            throw new \RuntimeException(
                'File upload tidak valid.'
            );
        }
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp'
        ];
        if (!isset($allowed[$mime])) {
            throw new \RuntimeException(
                'Format foto harus JPG, PNG, atau WEBP.'
            );
        }
        if (
            !is_dir($this->uploadDir) &&
            !mkdir($this->uploadDir, 0755, true) &&
            !is_dir($this->uploadDir)
        ) {
            throw new \RuntimeException(
                'Folder penyimpanan foto tidak tersedia.'
            );
        }
        $filename = bin2hex(random_bytes(16))
                  . '.'
                  . $allowed[$mime];
        $destination = $this->uploadDir . $filename;
        if (!move_uploaded_file(
            $file['tmp_name'],
            $destination
        )) {
            throw new \RuntimeException(
                'Foto gagal disimpan.'
            );
        }
        return $filename;
    }
    // =====================================================
    // HAPUS FOTO
    // =====================================================
    private function hapusFoto(?string $filename): void
    {
        if (!$filename) {
            return;
        }
        $path = $this->uploadDir . basename($filename);
        if (is_file($path)) {
            unlink($path);
        }
    }
    // =====================================================
    // INDEX
    // =====================================================
    public function index(): void
    {
        $this->checkLogin();
        $dataDokter = $this->dokterModel->getAll();
        $statistik = $this->dokterModel->getStatistics();
        require VIEW_PATH . 'Dokter/index.php';
    }
    // =====================================================
    // CREATE
    // =====================================================
    public function create(): void
    {
        $this->checkLogin();
        require VIEW_PATH . 'Dokter/create.php';
    }
    // =====================================================
    // STORE
    // =====================================================
    public function store(): void
    {
        $this->checkPost();
        $namadokter = trim($_POST['namadokter'] ?? '');
        $spesialis = trim($_POST['spesialis'] ?? '');
        $nohp = trim($_POST['nohp'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');
        $error = $this->validasiDokter(
            $namadokter,
            $spesialis,
            $nohp
        );
        if ($error !== null) {
            $this->flashRedirect(
                $error,
                'danger',
                'index.php?module=dokter&action=create'
            );
        }
        $foto = null;
        try {
            $foto = $this->uploadFoto();
            $success = $this->dokterModel->create(
                $namadokter,
                $spesialis !== '' ? $spesialis : null,
                $nohp !== '' ? $nohp : null,
                $alamat !== '' ? $alamat : null,
                $foto
            );
            if (!$success) {
                throw new \RuntimeException(
                    'Data dokter gagal disimpan.'
                );
            }
            $this->flashRedirect(
                'Data dokter berhasil ditambahkan.',
                'success',
                'index.php?module=dokter&action=index'
            );
        } catch (\Throwable $e) {
            $this->hapusFoto($foto);
            $this->handleError(
                $e,
                'Data dokter gagal ditambahkan. Periksa kembali data dan foto.'
            );
            $this->redirect(
                'index.php?module=dokter&action=create'
            );
        }
    }
    // =====================================================
    // SHOW
    // =====================================================
    public function show(): void
    {
        $this->checkLogin();
        $iddokter = (int) ($_GET['id'] ?? 0);
        $dokter = $this->dokterModel->getById($iddokter);
        if (!$dokter) {
            $this->flashRedirect(
                'Data dokter tidak ditemukan.',
                'danger',
                'index.php?module=dokter&action=index'
            );
        }
        $jadwal = $this->dokterModel
                       ->getRiwayatJadwal($iddokter);
        $kunjungan = $this->dokterModel
                          ->getRiwayatKunjungan($iddokter);
        $pendaftaran = $this->dokterModel
                            ->getRiwayatPendaftaran($iddokter);
        require VIEW_PATH . 'Dokter/show.php';
    }
    // =====================================================
    // EDIT
    // =====================================================
    public function edit(): void
    {
        $this->checkLogin();
        $iddokter = (int) ($_GET['id'] ?? 0);
        $dokter = $this->dokterModel->getById($iddokter);
        if (!$dokter) {
            $this->flashRedirect(
                'Data dokter tidak ditemukan.',
                'danger',
                'index.php?module=dokter&action=index'
            );
        }
        require VIEW_PATH . 'Dokter/edit.php';
    }
    // =====================================================
    // UPDATE
    // =====================================================
    public function update(): void
    {
        $this->checkPost();
        $iddokter = (int) ($_POST['iddokter'] ?? 0);
        $dokter = $this->dokterModel->getById($iddokter);
        if (!$dokter) {
            $this->flashRedirect(
                'Data dokter tidak ditemukan.',
                'danger',
                'index.php?module=dokter&action=index'
            );
        }
        $namadokter = trim($_POST['namadokter'] ?? '');
        $spesialis = trim($_POST['spesialis'] ?? '');
        $nohp = trim($_POST['nohp'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');
        $urlEdit = "index.php?module=dokter&action=edit&id={$iddokter}";
        $error = $this->validasiDokter(
            $namadokter,
            $spesialis,
            $nohp
        );
        if ($error !== null) {
            $this->flashRedirect(
                $error,
                'danger',
                $urlEdit
            );
        }
        $fotoBaru = null;
        $databaseUpdated = false;
        try {
            $fotoBaru = $this->uploadFoto();
            // Gunakan foto lama jika tidak upload foto baru.
            $foto = $fotoBaru ?? $dokter['foto'];
            $success = $this->dokterModel->update(
                $iddokter,
                $namadokter,
                $spesialis !== '' ? $spesialis : null,
                $nohp !== '' ? $nohp : null,
                $alamat !== '' ? $alamat : null,
                $foto
            );
            if (!$success) {
                throw new \RuntimeException(
                    'Data dokter gagal diperbarui.'
                );
            }
            $databaseUpdated = true;
            // Hapus foto lama setelah database berhasil.
            if ($fotoBaru !== null) {
                $this->hapusFoto($dokter['foto']);
            }
            $this->flashRedirect(
                'Data dokter berhasil diperbarui.',
                'success',
                "index.php?module=dokter&action=show&id={$iddokter}"
            );
        } catch (\Throwable $e) {
            // Jangan hapus foto baru jika database
            // sudah menyimpan nama file tersebut.
            if (!$databaseUpdated) {
                $this->hapusFoto($fotoBaru);
            }
            $this->handleError(
                $e,
                'Data dokter gagal diperbarui.'
            );
            $this->redirect($urlEdit);
        }
    }
    // =====================================================
    // DELETE
    // =====================================================
    public function delete(): void
    {
        $this->checkPost();
        $iddokter = (int) ($_POST['iddokter'] ?? 0);
        if ($iddokter <= 0) {
            $this->flashRedirect(
                'ID dokter tidak valid.',
                'danger',
                'index.php?module=dokter&action=index'
            );
        }
        $dokter = $this->dokterModel->getById($iddokter);
        if (!$dokter) {
            $this->flashRedirect(
                'Data dokter tidak ditemukan.',
                'danger',
                'index.php?module=dokter&action=index'
            );
        }
        try {
            $success = $this->dokterModel->delete($iddokter);
            if (!$success) {
                throw new \RuntimeException(
                    'Data dokter gagal dihapus.'
                );
            }
            // Hapus foto setelah data berhasil dihapus.
            $this->hapusFoto($dokter['foto']);
            $this->flashRedirect(
                'Data dokter berhasil dihapus.',
                'success',
                'index.php?module=dokter&action=index'
            );
        } catch (\Throwable $e) {
            $this->handleError(
                $e,
                'Dokter tidak dapat dihapus karena masih memiliki relasi jadwal dokter, kunjungan, atau pendaftaran checkup.'
            );
            $this->redirect(
                'index.php?module=dokter&action=index'
            );
        }
    }
}
/* Konten JadwalDokterController tersisip di bawah ini dan dinonaktifkan.
    private JadwalDokter $jadwalModel;
    private Dokter $dokterModel;
    private array $hari = [
        'Senin',
        'Selasa',
        'Rabu',
        'Kamis',
        'Jumat',
        'Sabtu',
        'Minggu'
    ];
    // =====================================================
    // CONSTRUCTOR
    // =====================================================
    public function __construct(
        JadwalDokter $jadwalModel,
        Dokter $dokterModel
    ) {
        $this->jadwalModel = $jadwalModel;
        $this->dokterModel = $dokterModel;
    }
    // =====================================================
    // HELPER REDIRECT
    // =====================================================
    private function redirect(string $action = 'index', int $id = 0): void
    {
        $url = 'index.php?module=jadwaldokter&action=' . $action;
        if ($id > 0) {
            $url .= '&id=' . $id;
        }
        header('Location: ' . $url);
        exit;
    }
    // =====================================================
    // HELPER VALIDASI POST DAN CSRF
    // =====================================================
    private function validatePost(): void
    {
        requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('405 - Metode permintaan tidak diizinkan.');
        }
        $token = $_POST['csrf_token'] ?? '';
        if (!is_string($token)) {
            http_response_code(419);
            exit('419 - Token CSRF tidak valid.');
        }
        verifyCsrfToken($token);
    }
    // =====================================================
    // HELPER VALIDASI BARIS JADWAL
    // =====================================================
    private function validasiBaris(
        string $hari,
        string $mulai,
        string $selesai
    ): ?string {
        if (!in_array($hari, $this->hari, true)) {
            return 'Hari praktik tidak valid.';
        }
        $polaJam = '/^(?:[01]\d|2[0-3]):[0-5]\d$/';
        if (!preg_match($polaJam, $mulai)) {
            return 'Format jam mulai tidak valid.';
        }
        if (!preg_match($polaJam, $selesai)) {
            return 'Format jam selesai tidak valid.';
        }
        if ($selesai <= $mulai) {
            return 'Jam selesai harus lebih besar daripada jam mulai.';
        }
        return null;
    }
    // =====================================================
    // HELPER VALIDASI DOKTER
    // =====================================================
    private function dokterTersedia(int $iddokter): bool
    {
        if ($iddokter <= 0) {
            return false;
        }
        $daftarDokter = $this->dokterModel->getAll();
        foreach ($daftarDokter as $dokter) {
            if (is_object($dokter)) {
                $dokter = (array) $dokter;
            }
            if ((int) ($dokter['iddokter'] ?? 0) === $iddokter) {
                return true;
            }
        }
        return false;
    }
    // =====================================================
    // HELPER RENDER VIEW
    // =====================================================
    private function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        require VIEW_PATH . 'JadwalDokter/' . $view . '.php';
    }
    // =====================================================
    // INDEX
    // =====================================================
    public function index(): void
    {
        requireLogin();
        $jadwal = $this->jadwalModel->getAll();
        // Mengambil statistik jadwal dokter
        $statistik = $this->jadwalModel->getStatistics();
        $this->render('index', [
            'title' => 'Data Jadwal Dokter',
            'jadwal' => $jadwal,
            'statistik' => $statistik
        ]);
    }
    // =====================================================
    // CREATE
    // =====================================================
    public function create(): void
    {
        requireLogin();
        $dokter = $this->dokterModel->getAll();
        $this->render('create', [
            'title' => 'Tambah Jadwal Dokter',
            'dokter' => $dokter,
            'hari' => $this->hari
        ]);
    }
    // =====================================================
    // STORE
    // MENYIMPAN BANYAK JADWAL SEKALIGUS
    // =====================================================
    public function store(): void
    {
        $this->validatePost();
        $iddokter = filter_var(
            $_POST['iddokter'] ?? null,
            FILTER_VALIDATE_INT
        );
        $hari = $_POST['haripraktik'] ?? [];
        $jamMulai = $_POST['jam_mulai'] ?? [];
        $jamSelesai = $_POST['jam_selesai'] ?? [];
        // Validasi dokter
        if (!$iddokter || !$this->dokterTersedia((int) $iddokter)) {
            setFlash('danger', 'Dokter yang dipilih tidak ditemukan.');
            $this->redirect('create');
        }
        // Pastikan semua input berbentuk array
        if (
            !is_array($hari) ||
            !is_array($jamMulai) ||
            !is_array($jamSelesai)
        ) {
            setFlash('danger', 'Format data jadwal tidak valid.');
            $this->redirect('create');
        }
        // Rapikan indeks array
        $hari = array_values($hari);
        $jamMulai = array_values($jamMulai);
        $jamSelesai = array_values($jamSelesai);
        $jumlah = count($hari);
        // Pastikan jumlah input sama dan minimal satu
        if (
            $jumlah < 1 ||
            count($jamMulai) !== $jumlah ||
            count($jamSelesai) !== $jumlah
        ) {
            setFlash('danger', 'Data jadwal tidak lengkap.');
            $this->redirect('create');
        }
        $daftarJadwal = [];
        // Validasi seluruh baris sebelum dikirim ke Model
        foreach ($hari as $index => $namaHari) {
            if (
                !is_string($namaHari) ||
                !is_string($jamMulai[$index]) ||
                !is_string($jamSelesai[$index])
            ) {
                setFlash(
                    'danger',
                    'Format data pada jadwal nomor ' . ($index + 1) . ' tidak valid.'
                );
                $this->redirect('create');
            }
            $mulai = $jamMulai[$index];
            $selesai = $jamSelesai[$index];
            $pesanValidasi = $this->validasiBaris(
                $namaHari,
                $mulai,
                $selesai
            );
            if ($pesanValidasi !== null) {
                setFlash(
                    'danger',
                    'Jadwal nomor ' . ($index + 1) . ': ' . $pesanValidasi
                );
                $this->redirect('create');
            }
            $daftarJadwal[] = [
                'hari' => $namaHari,
                'mulai' => $mulai . ':00',
                'selesai' => $selesai . ':00'
            ];
        }
        // Simpan semua jadwal menggunakan transaksi Model
        try {
            $berhasil = $this->jadwalModel->createMany(
                (int) $iddokter,
                $daftarJadwal
            );
            if ($berhasil) {
                setFlash(
                    'success',
                    'Semua jadwal praktik berhasil ditambahkan.'
                );
            } else {
                setFlash(
                    'danger',
                    'Jadwal praktik gagal ditambahkan.'
                );
                $this->redirect('create');
            }
        } catch (RuntimeException $e) {
            setFlash('danger', $e->getMessage());
            $this->redirect('create');
        } catch (Throwable $e) {
            error_log(
                '[JadwalDokterController::store] ' . $e->getMessage()
            );
            setFlash(
                'danger',
                'Terjadi kesalahan saat menyimpan jadwal praktik.'
            );
            $this->redirect('create');
        }
        $this->redirect('index');
    }
    // =====================================================
    // SHOW
    // =====================================================
    public function show(): void
    {
        requireLogin();
        $idjadwal = filter_input(
            INPUT_GET,
            'id',
            FILTER_VALIDATE_INT
        );
        if (!$idjadwal || $idjadwal <= 0) {
            setFlash('danger', 'ID jadwal tidak valid.');
            $this->redirect('index');
        }
        $jadwal = $this->jadwalModel->getById((int) $idjadwal);
        if (!$jadwal) {
            setFlash('danger', 'Data jadwal dokter tidak ditemukan.');
            $this->redirect('index');
        }
        $this->render('show', [
            'title' => 'Detail Jadwal Dokter',
            'jadwal' => $jadwal
        ]);
    }
    // =====================================================
    // EDIT
    // =====================================================
    public function edit(): void
    {
        requireLogin();
        $idjadwal = filter_input(
            INPUT_GET,
            'id',
            FILTER_VALIDATE_INT
        );
        if (!$idjadwal || $idjadwal <= 0) {
            setFlash('danger', 'ID jadwal tidak valid.');
            $this->redirect('index');
        }
        $jadwal = $this->jadwalModel->getById((int) $idjadwal);
        if (!$jadwal) {
            setFlash('danger', 'Data jadwal dokter tidak ditemukan.');
            $this->redirect('index');
        }
        $dokter = $this->dokterModel->getAll();
        $this->render('edit', [
            'title' => 'Edit Jadwal Dokter',
            'jadwal' => $jadwal,
            'dokter' => $dokter,
            'hari' => $this->hari
        ]);
    }
    // =====================================================
    // UPDATE
    // MENGUBAH SATU JADWAL
    // =====================================================
    public function update(): void
    {
        $this->validatePost();
        $idjadwal = filter_var(
            $_POST['idjadwal'] ?? null,
            FILTER_VALIDATE_INT
        );
        $iddokter = filter_var(
            $_POST['iddokter'] ?? null,
            FILTER_VALIDATE_INT
        );
        $hari = $_POST['haripraktik'] ?? '';
        $mulai = $_POST['jam_mulai'] ?? '';
        $selesai = $_POST['jam_selesai'] ?? '';
        if (!$idjadwal || $idjadwal <= 0) {
            setFlash('danger', 'ID jadwal tidak valid.');
            $this->redirect('index');
        }
        if (!$this->jadwalModel->getById((int) $idjadwal)) {
            setFlash('danger', 'Data jadwal dokter tidak ditemukan.');
            $this->redirect('index');
        }
        if (
            !$iddokter ||
            !$this->dokterTersedia((int) $iddokter)
        ) {
            setFlash('danger', 'Dokter yang dipilih tidak ditemukan.');
            $this->redirect('edit', (int) $idjadwal);
        }
        if (
            !is_string($hari) ||
            !is_string($mulai) ||
            !is_string($selesai)
        ) {
            setFlash('danger', 'Format data jadwal tidak valid.');
            $this->redirect('edit', (int) $idjadwal);
        }
        $pesanValidasi = $this->validasiBaris(
            $hari,
            $mulai,
            $selesai
        );
        if ($pesanValidasi !== null) {
            setFlash('danger', $pesanValidasi);
            $this->redirect('edit', (int) $idjadwal);
        }
        try {
            $berhasil = $this->jadwalModel->update(
                (int) $idjadwal,
                (int) $iddokter,
                $hari,
                $mulai . ':00',
                $selesai . ':00'
            );
            if ($berhasil) {
                setFlash(
                    'success',
                    'Jadwal praktik berhasil diperbarui.'
                );
            } else {
                setFlash(
                    'danger',
                    'Jadwal praktik gagal diperbarui.'
                );
                $this->redirect('edit', (int) $idjadwal);
            }
        } catch (RuntimeException $e) {
            setFlash('danger', $e->getMessage());
            $this->redirect('edit', (int) $idjadwal);
        } catch (Throwable $e) {
            error_log(
                '[JadwalDokterController::update] ' . $e->getMessage()
            );
            setFlash(
                'danger',
                'Terjadi kesalahan saat memperbarui jadwal praktik.'
            );
            $this->redirect('edit', (int) $idjadwal);
        }
        $this->redirect('index');
    }
    // =====================================================
    // DELETE
    // =====================================================
    public function delete(): void
    {
        $this->validatePost();
        $idjadwal = filter_var(
            $_POST['idjadwal'] ?? null,
            FILTER_VALIDATE_INT
        );
        if (!$idjadwal || $idjadwal <= 0) {
            setFlash('danger', 'ID jadwal tidak valid.');
            $this->redirect('index');
        }
        $jadwal = $this->jadwalModel->getById((int) $idjadwal);
        if (!$jadwal) {
            setFlash('danger', 'Data jadwal dokter tidak ditemukan.');
            $this->redirect('index');
        }
        try {
            $berhasil = $this->jadwalModel->delete((int) $idjadwal);
            if ($berhasil) {
                setFlash(
                    'success',
                    'Jadwal praktik berhasil dihapus.'
                );
            } else {
                setFlash(
                    'danger',
                    'Jadwal praktik gagal dihapus.'
                );
            }
        } catch (Throwable $e) {
            error_log(
                '[JadwalDokterController::delete] ' . $e->getMessage()
            );
            setFlash(
                'danger',
                'Terjadi kesalahan saat menghapus jadwal praktik.'
            );
        }
        $this->redirect('index');
    }
}
*/
