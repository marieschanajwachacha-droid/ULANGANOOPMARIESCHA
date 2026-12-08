<?php
$judul = 'Daftar Obat - KlinikMariescha';
$zona = 'public';
require_once __DIR__ . '/../component/header.php';
require_once __DIR__ . '/../component/landing/navbar.php';
?>
<style>
.page-hero{background:linear-gradient(120deg,#0d6efd,#084298);color:white;padding:35px;border-radius:12px;margin-bottom:30px}
.page-hero h1{font-size:27px;font-weight:700}
.page-hero p{font-size:13px;line-height:1.8;margin-bottom:0}
.section-title{font-size:20px;font-weight:700;margin-bottom:5px}
.section-subtitle{color:#6c757d;margin-bottom:20px;font-size:14px}
.medicine-card{border:0;border-radius:10px;box-shadow:0 2px 10px rgba(0,0,0,.07);height:100%;transition:.2s}
.medicine-card:hover{transform:translateY(-4px);box-shadow:0 5px 16px rgba(0,0,0,.12)}
.medicine-photo,.medicine-placeholder{width:100%;height:180px;border-radius:8px;background:#f1f3f5}
.medicine-photo{object-fit:contain;padding:10px}
.medicine-placeholder{color:#adb5bd;font-size:60px}
.medicine-name{font-size:15px;font-weight:700;margin-bottom:5px}
.medicine-brand{font-size:13px;color:#6c757d;margin-bottom:8px}
.medicine-price{font-size:16px;font-weight:700;color:#198754}
.section-space{margin-bottom:35px}
@media (max-width:576px){.page-hero{padding:25px 20px}.page-hero h1{font-size:23px}.medicine-photo,.medicine-placeholder{height:145px}.medicine-name{font-size:13px}}
</style>
<div class="container-fluid px-3 px-md-4 py-4">
    <section class="page-hero">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-light text-primary mb-3">
                    <i class="bi bi-capsule"></i>
                    Informasi Ketersediaan Obat
                </span>
                <h1>Daftar Obat Kami</h1>
                <p>
                    Lihat informasi obat beserta merk dan kategori yang tersedia
                    di KlinikMariescha.
                </p>
            </div>
            <div class="col-lg-4 text-center mt-3 mt-lg-0">
                <i class="bi bi-capsule-pill" style="font-size:100px;opacity:.9"></i>
            </div>
        </div>
    </section>

    <section class="section-space">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h2 class="section-title">Obat Tersedia</h2>
                <p class="section-subtitle mb-0">Informasi seluruh obat klinik.</p>
            </div>
            <a href="index.php?module=landing&action=home" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Beranda
            </a>
        </div>

        <div class="row g-3">
            <?php if (!empty($obat)): ?>
                <?php foreach ($obat as $row): ?>
                    <div class="col-6 col-md-3">
                        <div class="card medicine-card p-2">
                            <?php if (!empty($row['foto'])): ?>
                                <img
                                    src="assets/images/obat/<?= htmlspecialchars(basename($row['foto'])) ?>"
                                    class="medicine-photo"
                                    alt="<?= htmlspecialchars($row['namaobat']) ?>"
                                >
                            <?php else: ?>
                                <div class="medicine-placeholder d-flex align-items-center justify-content-center">
                                    <i class="bi bi-capsule"></i>
                                </div>
                            <?php endif; ?>
                            <div class="card-body px-2 pb-2">
                                <h6 class="medicine-name">
                                    <?= htmlspecialchars($row['namaobat']) ?>
                                </h6>
                                <p class="medicine-brand mb-2">
                                    <?= htmlspecialchars($row['namamerk'] ?? '-') ?>
                                    <span class="mx-1">&middot;</span>
                                    <?= htmlspecialchars($row['namakategori'] ?? '-') ?>
                                </p>
                                <p class="medicine-price mb-2">
                                    Rp <?= number_format((int) $row['harga'], 0, ',', '.') ?>
                                </p>
                                <a
                                    href="index.php?module=landing&action=detilobat&id=<?= (int) $row['idobat'] ?>"
                                    class="btn btn-primary btn-sm w-100"
                                >
                                    <i class="bi bi-eye"></i> Detail Obat
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <i class="bi bi-info-circle"></i>
                        Belum ada data obat yang tersedia.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
</div>
<?php
require_once __DIR__ . '/../component/landing/footer.php';
require_once __DIR__ . '/../component/footerjs.php';
?>
