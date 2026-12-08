<?php
$bulan = is_string($bulan ?? null) ? $bulan : date('Y-m');
$rows = is_array($rows ?? null) ? $rows : [];
$ringkasan = is_array($ringkasan ?? null) ? $ringkasan : [];
$namaBulan = $namaBulan ?? date('F', strtotime($bulan . '-01'));
$namaBulanIndonesia = [
    1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
][(int) date('n', strtotime($bulan . '-01'))];
$totalKunjungan = (int) ($ringkasan['total_kunjungan'] ?? count($rows));
$totalBiaya = (int) ($ringkasan['total_pendapatan'] ?? 0);
$totalLunas = (int) ($ringkasan['kunjungan_lunas'] ?? 0);
$totalBelumBayar = max(0, $totalKunjungan - $totalLunas);
$flash = getFlash();
$e = static fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<?php
$judul = 'Laporan Bulanan';
$zona = 'user';
require_once __DIR__ . '/../component/header.php';
?>
<div class="d-flex min-vh-100">
    <?php require VIEW_PATH . 'component/user/sidebar.php'; ?>
    <div class="flex-grow-1 d-flex flex-column min-w-0">
        <?php require VIEW_PATH . 'component/user/navbar.php'; ?>
        <main class="flex-grow-1 p-4">
            <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div><h4 class="fw-bold mb-1">Laporan Bulanan</h4>
                        <p class="text-muted mb-0">Rekap kunjungan pasien berdasarkan bulan.</p></div>
                </div>
                <?php if ($flash): ?>
                    <div class="alert alert-<?= $e($flash['type'] ?? 'info') ?>"><?= $e($flash['message'] ?? '') ?></div>
                <?php endif; ?>
                <div class="card shadow-sm mb-4"><div class="card-body">
                    <form method="get" action="index.php" class="row g-3 align-items-end">
                        <input type="hidden" name="module" value="laporan">
                        <input type="hidden" name="action" value="laporanbulanan">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" for="bulanLaporan">Pilih Bulan</label>
                            <input class="form-control" type="month" id="bulanLaporan" name="bulan" value="<?= $e($bulan) ?>" required>
                        </div>
                        <div class="col-md-8">
                            <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i> Tampilkan</button>
                            <a class="btn btn-secondary" href="index.php?module=laporan&action=laporanbulanan">Reset</a>
                            <a class="btn btn-danger" target="_blank" href="index.php?module=laporan&action=cetaklaporanbulanan&bulan=<?= urlencode($bulan) ?>"><i class="bi bi-printer"></i> Cetak</a>
                        </div>
                    </form>
                </div></div>
                <div class="row g-3 mb-4">
                    <div class="col-md-3"><div class="card shadow-sm"><div class="card-body"><div class="text-muted">Total Kunjungan</div><h3><?= $totalKunjungan ?></h3></div></div></div>
                    <div class="col-md-3"><div class="card shadow-sm"><div class="card-body"><div class="text-muted">Total Biaya</div><h5>Rp <?= number_format($totalBiaya, 0, ',', '.') ?></h5></div></div></div>
                    <div class="col-md-3"><div class="card shadow-sm"><div class="card-body"><div class="text-muted">Pembayaran Lunas</div><h3 class="text-success"><?= $totalLunas ?></h3></div></div></div>
                    <div class="col-md-3"><div class="card shadow-sm"><div class="card-body"><div class="text-muted">Belum Lunas</div><h3 class="text-danger"><?= $totalBelumBayar ?></h3></div></div></div>
                </div>
                <div class="card shadow-sm"><div class="card-header bg-white fw-bold">
                    Data Kunjungan <?= $e($namaBulanIndonesia) ?> <?= (int) substr($bulan, 0, 4) ?>
                </div><div class="card-body"><div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light"><tr>
                            <th>No.</th><th>Tanggal</th><th>Pasien</th><th>Dokter</th><th>Petugas</th>
                            <th>Keluhan</th><th>Diagnosis</th><th>Total</th><th>Pembayaran</th><th>Status</th>
                        </tr></thead>
                        <tbody>
                            <?php if (!$rows): ?>
                                <tr><td colspan="10" class="text-center text-muted py-4">Tidak ada kunjungan pada bulan ini.</td></tr>
                            <?php else: foreach ($rows as $i => $row): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td><td><?= $e($row['tanggalkunjungan'] ?? '') ?></td>
                                    <td><?= $e($row['namapasien'] ?? '-') ?></td><td><?= $e($row['namadokter'] ?? '-') ?></td>
                                    <td><?= $e($row['namauser'] ?? '-') ?></td><td><?= $e($row['keluhan'] ?? '-') ?></td>
                                    <td><?= $e($row['diagnosis'] ?? '-') ?></td>
                                    <td class="text-end">Rp <?= number_format((int) ($row['totalkunjungan'] ?? 0), 0, ',', '.') ?></td>
                                    <td><span class="badge bg-<?= ($row['statuspembayaran'] ?? '') === 'Lunas' ? 'success' : 'danger' ?>"><?= $e($row['statuspembayaran'] ?? 'Belum Bayar') ?></span></td>
                                    <td><?= $e($row['statuskunjungan'] ?? '-') ?></td>
                                </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                        <?php if ($rows): ?><tfoot class="table-light"><tr><th colspan="7" class="text-end">Total</th>
                            <th class="text-end">Rp <?= number_format($totalBiaya, 0, ',', '.') ?></th><th colspan="2"></th></tr></tfoot><?php endif; ?>
                    </table>
                </div></div></div>
            </div>
        </main>
        <?php require VIEW_PATH . 'component/user/footer.php'; ?>
    </div>
</div>
<?php require VIEW_PATH . 'component/footerjs.php'; ?>