<?php
$judul = 'Detail Obat Kunjungan';
$zona = 'user';
require_once __DIR__ . '/../component/header.php';
$flash = getFlash();
$detail = is_array($dataDetil ?? null) ? $dataDetil : [];
$e = static fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$idDetail = (int) ($detail['iddetilkunjungan'] ?? 0);
$idKunjungan = (int) ($detail['idkunjungan'] ?? 0);
?>
<div class="d-flex min-vh-100">
    <?php require __DIR__ . '/../component/user/sidebar.php'; ?>
    <div class="flex-grow-1 min-w-0">
        <?php require __DIR__ . '/../component/user/navbar.php'; ?>
        <main class="container-fluid py-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="fw-bold mb-0">Detail Obat Kunjungan</h4>
                <a class="btn btn-outline-secondary" href="index.php?module=kunjungan&action=show&id=<?= $idKunjungan ?>">Kembali ke Kunjungan</a>
            </div>
            <?php if ($flash): ?><div class="alert alert-<?= $e($flash['type'] ?? 'info') ?>"><?= $e($flash['message'] ?? '') ?></div><?php endif; ?>
            <div class="card shadow-sm"><div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-3">ID Detail</dt><dd class="col-sm-9">#<?= $idDetail ?></dd>
                    <dt class="col-sm-3">ID Kunjungan</dt><dd class="col-sm-9">#<?= $idKunjungan ?></dd>
                    <dt class="col-sm-3">Nama Obat</dt><dd class="col-sm-9"><?= $e($detail['namaobat'] ?? '-') ?></dd>
                    <dt class="col-sm-3">Jumlah</dt><dd class="col-sm-9"><?= number_format((int) ($detail['jumlah'] ?? 0)) ?></dd>
                    <dt class="col-sm-3">Harga Satuan</dt><dd class="col-sm-9">Rp <?= number_format((int) ($detail['harga'] ?? 0), 0, ',', '.') ?></dd>
                    <dt class="col-sm-3">Subtotal</dt><dd class="col-sm-9">Rp <?= number_format((int) ($detail['subtotal'] ?? 0), 0, ',', '.') ?></dd>
                    <dt class="col-sm-3">Aturan Pakai</dt><dd class="col-sm-9"><?= nl2br($e($detail['aturanpakai'] ?? '-')) ?></dd>
                </dl>
                <div class="mt-3">
                    <a class="btn btn-warning" href="index.php?module=detilkunjungan&action=edit&id=<?= $idDetail ?>">Edit</a>
                    <form class="d-inline" method="post" action="index.php?module=detilkunjungan&action=delete"
                          onsubmit="return confirm('Hapus obat ini dari kunjungan?')">
                        <input type="hidden" name="_token" value="<?= $e(csrfToken()) ?>">
                        <input type="hidden" name="iddetilkunjungan" value="<?= $idDetail ?>">
                        <button class="btn btn-danger" type="submit">Hapus</button>
                    </form>
                </div>
            </div></div>
        </main>
        <?php require __DIR__ . '/../component/user/footer.php'; ?>
    </div>
</div>
<?php require __DIR__ . '/../component/footerjs.php'; ?>