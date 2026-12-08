<?php
$judul = 'Detail Kunjungan';
$zona = 'user';
require_once __DIR__ . '/../component/header.php';
$flash = getFlash();
$rows = is_array($dataDetil ?? null) ? $dataDetil : [];
$e = static fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<div class="d-flex min-vh-100">
    <?php require __DIR__ . '/../component/user/sidebar.php'; ?>
    <div class="flex-grow-1 min-w-0">
        <?php require __DIR__ . '/../component/user/navbar.php'; ?>
        <main class="container-fluid py-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="fw-bold mb-1">Detail Obat Kunjungan</h4>
                    <p class="text-muted mb-0">Daftar obat yang tercatat pada kunjungan pasien.</p>
                </div>
                <a class="btn btn-outline-secondary" href="index.php?module=kunjungan&action=index">
                    <i class="bi bi-arrow-left"></i> Kembali ke Kunjungan
                </a>
            </div>
            <?php if ($flash): ?>
                <div class="alert alert-<?= $e($flash['type'] ?? 'info') ?>"><?= $e($flash['message'] ?? '') ?></div>
            <?php endif; ?>
            <div class="card shadow-sm">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No.</th><th>ID Kunjungan</th><th>Obat</th><th>Jumlah</th>
                                <th>Harga</th><th>Subtotal</th><th>Aturan Pakai</th><th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!$rows): ?>
                                <tr><td colspan="8" class="text-center text-muted py-4">Belum ada detail obat.</td></tr>
                            <?php else: ?>
                                <?php foreach ($rows as $i => $row): ?>
                                    <tr>
                                        <td><?= $i + 1 ?></td>
                                        <td>#<?= (int) $row['idkunjungan'] ?></td>
                                        <td><?= $e($row['namaobat'] ?? '-') ?></td>
                                        <td><?= number_format((int) $row['jumlah']) ?></td>
                                        <td>Rp <?= number_format((int) $row['harga'], 0, ',', '.') ?></td>
                                        <td>Rp <?= number_format((int) $row['subtotal'], 0, ',', '.') ?></td>
                                        <td><?= $e($row['aturanpakai'] ?? '-') ?></td>
                                        <td class="text-nowrap">
                                            <a class="btn btn-sm btn-outline-primary"
                                               href="index.php?module=detilkunjungan&action=show&id=<?= (int) $row['iddetilkunjungan'] ?>">Detail</a>
                                            <a class="btn btn-sm btn-outline-warning"
                                               href="index.php?module=detilkunjungan&action=edit&id=<?= (int) $row['iddetilkunjungan'] ?>">Edit</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
        <?php require __DIR__ . '/../component/user/footer.php'; ?>
    </div>
</div>
<?php require __DIR__ . '/../component/footerjs.php'; ?>