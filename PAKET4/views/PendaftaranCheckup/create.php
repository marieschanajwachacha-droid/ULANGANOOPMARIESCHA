<?php
$judul = 'Tambah Pendaftaran Checkup';
$zona = 'user';
require_once __DIR__ . '/../component/header.php';
$flash = getFlash();
$daftarPasien = is_array($pasien ?? null) ? $pasien : [];
$daftarJadwal = is_array($jadwal ?? null) ? $jadwal : [];
$e = static fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<div class="d-flex min-vh-100">
    <?php require __DIR__ . '/../component/user/sidebar.php'; ?>
    <div class="flex-grow-1 min-w-0">
        <?php require __DIR__ . '/../component/user/navbar.php'; ?>
        <main class="container-fluid py-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div><h4 class="fw-bold mb-1">Tambah Pendaftaran Checkup</h4>
                    <p class="text-muted mb-0">Daftarkan pasien untuk pemeriksaan dokter.</p></div>
                <a class="btn btn-outline-secondary" href="index.php?module=pendaftarancheckup&action=index">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
            <?php if ($flash): ?>
                <div class="alert alert-<?= $e($flash['type'] ?? 'info') ?> alert-dismissible fade show">
                    <?= $e($flash['message'] ?? '') ?>
                    <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            <?php endif; ?>
            <?php if (!$daftarPasien || !$daftarJadwal): ?>
                <div class="alert alert-warning">
                    <?php if (!$daftarPasien): ?>Data pasien belum tersedia. <?php endif; ?>
                    <?php if (!$daftarJadwal): ?>Jadwal dokter belum tersedia, buat jadwal terlebih dahulu.<?php endif; ?>
                </div>
            <?php endif; ?>
            <div class="card shadow-sm"><div class="card-body">
                <form method="post" action="index.php?module=pendaftarancheckup&action=store">
                    <input type="hidden" name="csrf_token" value="<?= $e(csrfToken()) ?>">
                    <div class="mb-3">
                        <label class="form-label" for="idpasien">Pasien</label>
                        <select class="form-select" name="idpasien" id="idpasien" required>
                            <option value="">-- Pilih pasien --</option>
                            <?php foreach ($daftarPasien as $item): ?>
                                <option value="<?= (int) $item['idpasien'] ?>"><?= $e($item['namapasien']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="idjadwal">Dokter dan jadwal praktik</label>
                        <select class="form-select" name="idjadwal" id="idjadwal" required>
                            <option value="">-- Pilih jadwal --</option>
                            <?php foreach ($daftarJadwal as $item): ?>
                                <option value="<?= (int) $item['idjadwal'] ?>">
                                    <?= $e($item['namadokter'] ?? '-') ?>
                                    <?= !empty($item['spesialis']) ? ' — ' . $e($item['spesialis']) : '' ?>
                                    | <?= $e($item['haripraktik'] ?? '-') ?>
                                    <?= $e(substr((string) ($item['jam_mulai'] ?? ''), 0, 5)) ?>–<?= $e(substr((string) ($item['jam_selesai'] ?? ''), 0, 5)) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="tanggalperiksa">Tanggal pemeriksaan</label>
                        <input class="form-control" type="date" name="tanggalperiksa" id="tanggalperiksa"
                               min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="keluhan">Keluhan</label>
                        <textarea class="form-control" name="keluhan" id="keluhan" rows="4" maxlength="2000" required></textarea>
                    </div>
                    <button class="btn btn-primary" type="submit" <?= (!$daftarPasien || !$daftarJadwal) ? 'disabled' : '' ?>>
                        <i class="bi bi-save"></i> Simpan Pendaftaran
                    </button>
                </form>
            </div></div>
        </main>
        <?php require __DIR__ . '/../component/user/footer.php'; ?>
    </div>
</div>
<?php require __DIR__ . '/../component/footerjs.php'; ?>