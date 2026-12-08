<?php
$judul = isset($kunjungan) ? 'Proses Kunjungan' : 'Buat Kunjungan';
$zona = 'user';
require_once __DIR__ . '/../component/header.php';
$flash = getFlash();
$kunjungan = is_array($kunjungan ?? null) ? $kunjungan : null;
$pendaftaran = is_array($pendaftaran ?? null) ? $pendaftaran : [];
$obat = is_array($obat ?? null) ? $obat : [];
$isProses = $kunjungan !== null && !empty($kunjungan['idkunjungan']);
$e = static fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<div class="d-flex min-vh-100">
    <?php require __DIR__ . '/../component/user/sidebar.php'; ?>
    <div class="flex-grow-1 min-w-0">
        <?php require __DIR__ . '/../component/user/navbar.php'; ?>
        <main class="container-fluid py-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="fw-bold mb-1"><?= $isProses ? 'Proses Kunjungan' : 'Buat Kunjungan' ?></h4>
                    <p class="text-muted mb-0"><?= $isProses ? 'Lengkapi diagnosis, obat, dan pembayaran.' : 'Pilih pendaftaran checkup yang telah disetujui.' ?></p>
                </div>
                <a class="btn btn-outline-secondary" href="index.php?module=kunjungan&action=index">Kembali</a>
            </div>
            <?php if ($flash): ?><div class="alert alert-<?= $e($flash['type'] ?? 'info') ?>"><?= $e($flash['message'] ?? '') ?></div><?php endif; ?>

            <?php if (!$isProses): ?>
                <div class="card shadow-sm"><div class="card-body">
                    <?php if (!$pendaftaran): ?>
                        <div class="alert alert-info mb-0">Belum ada pendaftaran checkup yang disetujui dan siap diproses.</div>
                    <?php else: ?>
                        <form method="post" action="index.php?module=kunjungan&action=store">
                            <input type="hidden" name="csrf_token" value="<?= $e(csrfToken()) ?>">
                            <div class="mb-3">
                                <label class="form-label" for="idpendaftaran">Pendaftaran</label>
                                <select class="form-select" name="idpendaftaran" id="idpendaftaran" required>
                                    <option value="">-- Pilih pasien dan jadwal --</option>
                                    <?php foreach ($pendaftaran as $item): ?>
                                        <option value="<?= (int) $item['idpendaftaran'] ?>">
                                            <?= $e($item['namapasien'] ?? '-') ?> —
                                            <?= $e($item['namadokter'] ?? '-') ?>,
                                            <?= $e($item['haripraktik'] ?? '-') ?>
                                            <?= $e(substr((string) ($item['jam_mulai'] ?? ''), 0, 5)) ?>
                                            (<?= $e($item['tanggalperiksa'] ?? '-') ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="diagnosis">Diagnosis awal (opsional)</label>
                                <textarea class="form-control" name="diagnosis" id="diagnosis" rows="3" maxlength="1000"></textarea>
                            </div>
                            <button class="btn btn-primary" type="submit"><i class="bi bi-check2-circle"></i> Buat Kunjungan</button>
                        </form>
                    <?php endif; ?>
                </div></div>
            <?php else: ?>
                <div class="card shadow-sm"><div class="card-body">
                    <p><strong>Pasien:</strong> <?= $e($kunjungan['namapasien'] ?? '-') ?></p>
                    <p><strong>Dokter:</strong> <?= $e($kunjungan['namadokter'] ?? '-') ?></p>
                    <p><strong>Tanggal:</strong> <?= $e($kunjungan['tanggalkunjungan'] ?? $kunjungan['tanggalperiksa'] ?? '-') ?></p>
                    <form method="post" action="index.php?module=kunjungan&action=simpanProses">
                        <input type="hidden" name="csrf_token" value="<?= $e(csrfToken()) ?>">
                        <input type="hidden" name="idkunjungan" value="<?= (int) $kunjungan['idkunjungan'] ?>">
                        <div class="mb-3">
                            <label class="form-label" for="diagnosis">Diagnosis</label>
                            <textarea class="form-control" name="diagnosis" id="diagnosis" rows="3" required><?= $e($kunjungan['diagnosis'] ?? '') ?></textarea>
                        </div>
                        <h5 class="mt-4">Obat yang diberikan</h5>
                        <div id="obat-list">
                            <div class="row g-2 align-items-end mb-3 obat-row">
                                <div class="col-md-5"><label class="form-label">Obat</label>
                                    <select class="form-select" name="idobat[]" required>
                                        <option value="">-- Pilih obat --</option>
                                        <?php foreach ($obat as $item): ?>
                                            <option value="<?= (int) $item['idobat'] ?>" <?= (int) ($item['stok'] ?? 0) <= 0 ? 'disabled' : '' ?>>
                                                <?= $e($item['namaobat']) ?> — stok <?= (int) $item['stok'] ?>, Rp <?= number_format((int) $item['harga'], 0, ',', '.') ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-2"><label class="form-label">Jumlah</label><input class="form-control" name="jumlah[]" type="number" min="1" value="1" required></div>
                                <div class="col-md-4"><label class="form-label">Aturan pakai</label><input class="form-control" name="aturanpakai[]" maxlength="255" required></div>
                                <div class="col-md-1"><button class="btn btn-outline-danger hapus-obat" type="button" aria-label="Hapus baris">&times;</button></div>
                            </div>
                        </div>
                        <button class="btn btn-outline-primary btn-sm mb-3" id="tambah-obat" type="button"><i class="bi bi-plus"></i> Tambah Obat</button>
                        <div class="mb-3">
                            <label class="form-label" for="jumlahbayar">Jumlah pembayaran</label>
                            <input class="form-control" type="number" min="0" name="jumlahbayar" id="jumlahbayar" value="0" required>
                        </div>
                        <button class="btn btn-success" type="submit"><i class="bi bi-save"></i> Simpan Proses</button>
                    </form>
                </div></div>
                <template id="obat-template">
                    <div class="row g-2 align-items-end mb-3 obat-row">
                        <div class="col-md-5"><label class="form-label">Obat</label><select class="form-select" name="idobat[]" required><option value="">-- Pilih obat --</option><?php foreach ($obat as $item): ?><option value="<?= (int) $item['idobat'] ?>" <?= (int) ($item['stok'] ?? 0) <= 0 ? 'disabled' : '' ?>><?= $e($item['namaobat']) ?> — stok <?= (int) $item['stok'] ?></option><?php endforeach; ?></select></div>
                        <div class="col-md-2"><label class="form-label">Jumlah</label><input class="form-control" name="jumlah[]" type="number" min="1" value="1" required></div>
                        <div class="col-md-4"><label class="form-label">Aturan pakai</label><input class="form-control" name="aturanpakai[]" maxlength="255" required></div>
                        <div class="col-md-1"><button class="btn btn-outline-danger hapus-obat" type="button" aria-label="Hapus baris">&times;</button></div>
                    </div>
                </template>
                <script>
                document.getElementById('tambah-obat').addEventListener('click', function () {
                    document.getElementById('obat-list').appendChild(
                        document.getElementById('obat-template').content.cloneNode(true)
                    );
                });
                document.getElementById('obat-list').addEventListener('click', function (event) {
                    if (event.target.closest('.hapus-obat') && this.querySelectorAll('.obat-row').length > 1) {
                        event.target.closest('.obat-row').remove();
                    }
                });
                </script>
            <?php endif; ?>
        </main>
        <?php require __DIR__ . '/../component/user/footer.php'; ?>
    </div>
</div>
<?php require __DIR__ . '/../component/footerjs.php'; ?>