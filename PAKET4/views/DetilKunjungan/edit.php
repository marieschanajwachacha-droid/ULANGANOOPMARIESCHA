<?php
$judul = 'Edit Detail Kunjungan';
$zona = 'user';
require_once __DIR__ . '/../component/header.php';
$flash = getFlash();
$detail = is_array($dataDetil ?? null) ? $dataDetil : [];
$kunjungan = is_array($dataKunjungan ?? null) ? $dataKunjungan : [];
$obat = is_array($dataObat ?? null) ? $dataObat : [];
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
                <div><h4 class="fw-bold mb-1">Edit Detail Obat</h4>
                    <p class="text-muted mb-0">Kunjungan #<?= $idKunjungan ?> — <?= $e($kunjungan['namapasien'] ?? '-') ?></p></div>
                <a class="btn btn-outline-secondary" href="index.php?module=kunjungan&action=show&id=<?= $idKunjungan ?>">Kembali</a>
            </div>
            <?php if ($flash): ?><div class="alert alert-<?= $e($flash['type'] ?? 'info') ?>"><?= $e($flash['message'] ?? '') ?></div><?php endif; ?>
            <div class="card shadow-sm"><div class="card-body">
                <form method="post" action="index.php?module=detilkunjungan&action=update">
                    <input type="hidden" name="_token" value="<?= $e(csrfToken()) ?>">
                    <input type="hidden" name="iddetilkunjungan" value="<?= $idDetail ?>">
                    <input type="hidden" name="idkunjungan" value="<?= $idKunjungan ?>">
                    <div class="mb-3"><label class="form-label" for="idobat">Obat</label>
                        <select class="form-select" id="idobat" name="idobat" required>
                            <?php foreach ($obat as $item): ?>
                                <option value="<?= (int) $item['idobat'] ?>" <?= (int) $item['idobat'] === (int) $detail['idobat'] ? 'selected' : '' ?>>
                                    <?= $e($item['namaobat']) ?> — stok <?= number_format((int) ($item['stok'] ?? 0)) ?>,
                                    Rp <?= number_format((int) ($item['harga'] ?? 0), 0, ',', '.') ?>
                                </option>
                            <?php endforeach; ?>
                        </select></div>
                    <div class="mb-3"><label class="form-label" for="jumlah">Jumlah</label>
                        <input class="form-control" type="number" id="jumlah" name="jumlah" min="1" value="<?= (int) ($detail['jumlah'] ?? 1) ?>" required></div>
                    <div class="mb-3"><label class="form-label" for="aturanpakai">Aturan pakai</label>
                        <textarea class="form-control" id="aturanpakai" name="aturanpakai" rows="3" maxlength="255" required><?= $e($detail['aturanpakai'] ?? '') ?></textarea></div>
                    <button class="btn btn-primary" type="submit"><i class="bi bi-save"></i> Simpan Perubahan</button>
                </form>
            </div></div>
        </main>
        <?php require __DIR__ . '/../component/user/footer.php'; ?>
    </div>
</div>
<?php require __DIR__ . '/../component/footerjs.php'; ?>