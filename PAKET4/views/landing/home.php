<?php
$judul = 'Beranda';
$zona = 'public';
require_once __DIR__ . '/../component/header.php';
require_once __DIR__ . '/../component/landing/navbar.php';
?>
<style>
.home-hero{position:relative;overflow:hidden;padding:clamp(35px,7vw,80px) 25px;border-radius:20px;background:linear-gradient(125deg,#064e3b,#059669 58%,#0ea5a4);color:#fff}
.home-hero::after{position:absolute;right:-60px;bottom:-150px;width:360px;height:360px;border:1px solid rgba(255,255,255,.2);border-radius:50%;content:""}
.home-hero-content{position:relative;z-index:1;max-width:720px}
.home-hero h1{font-size:clamp(30px,5vw,52px);font-weight:800;line-height:1.15}
.home-hero p{max-width:620px;font-size:15px;line-height:1.8;color:rgba(255,255,255,.88)}
.section-space{padding:42px 0}
.section-title{font-size:clamp(22px,3vw,30px);font-weight:800;color:#12352e}
.section-subtitle{color:#64748b;font-size:13px}
.info-card{height:100%;overflow:hidden;border:1px solid #e8eef0;border-radius:15px;box-shadow:0 5px 20px rgba(15,23,42,.06);transition:transform .2s ease,box-shadow .2s ease}
.info-card:hover{transform:translateY(-4px);box-shadow:0 12px 28px rgba(15,23,42,.12)}
.doctor-photo,.medicine-photo{display:flex;width:100%;height:190px;align-items:center;justify-content:center;object-fit:cover;border-radius:10px;background:#f1f5f9}
.price{font-weight:700;color:#047857}
@media(max-width:575.98px){.doctor-photo,.medicine-photo{height:145px}.section-space{padding:30px 0}}
</style>
<div class="container-fluid px-3 px-lg-4 py-4">
    <section class="home-hero mb-4">
        <div class="home-hero-content">
            <span class="badge rounded-pill bg-white text-success mb-3">Pelayanan kesehatan keluarga</span>
            <h1>Selamat Datang di KlinikMariescha</h1>
            <p class="mb-4">Temukan informasi dokter dan obat, serta akses layanan pemeriksaan dengan mudah.</p>
            <a href="index.php?module=landing&action=daftardokter" class="btn btn-light text-success fw-semibold">
                <i class="bi bi-calendar-check"></i> Lihat Dokter
            </a>
        </div>
    </section>
    <section class="section-space">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h2 class="section-title mb-1">Dokter Kami</h2>
                <p class="section-subtitle mb-0">Kenali dokter dan bidang keahlian yang tersedia.</p>
            </div>
            <a href="index.php?module=landing&action=daftardokter"
               class="btn btn-outline-primary btn-sm">
                Lihat Semua
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <div class="row g-3">
            <?php if (!empty($dokter)): ?>
                <?php foreach ($dokter as $row): ?>
                    <div class="col-6 col-md-3">
                        <div class="card info-card p-2">
                            <?php if (!empty($row['foto'])): ?>
                                <img
                                    src="assets/images/dokter/<?= htmlspecialchars(basename($row['foto'])) ?>"
                                    class="doctor-photo"
                                    alt="<?= htmlspecialchars($row['namadokter']) ?>"
                                >
                            <?php else: ?>
                                <div class="doctor-photo d-flex align-items-center justify-content-center">
                                    <i class="bi bi-person-circle text-secondary"
                                       style="font-size: 65px;"></i>
                                </div>
                            <?php endif; ?>
                            <div class="card-body px-2 pb-2">
                                <h6 class="fw-bold mb-1">
                                    <?= htmlspecialchars($row['namadokter']) ?>
                                </h6>
                                <p class="text-muted mb-2">
                                    <?= htmlspecialchars($row['spesialis']) ?>
                                </p>
                                <a href="index.php?module=landing&action=detildokter&id=<?= (int) $row['iddokter'] ?>"
                                   class="btn btn-primary btn-sm w-100">
                                    <i class="bi bi-eye"></i>
                                    Detail Dokter
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        Belum ada data dokter yang tersedia.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <!-- DAFTAR OBAT -->
    <section class="section-space">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h2 class="section-title">Informasi Obat</h2>
                <p class="section-subtitle mb-0">
                    Lihat informasi obat yang tersedia.
                </p>
            </div>
            <a href="index.php?module=landing&action=daftarobat"
               class="btn btn-outline-primary btn-sm">
                Lihat Semua
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <div class="row g-3">
            <?php if (!empty($obat)): ?>
                <?php foreach ($obat as $row): ?>
                    <div class="col-6 col-md-3">
                        <div class="card info-card p-2">
                            <?php if (!empty($row['foto'])): ?>
                                <img
                                    src="assets/images/obat/<?= htmlspecialchars(basename($row['foto'])) ?>"
                                    class="medicine-photo"
                                    alt="<?= htmlspecialchars($row['namaobat']) ?>"
                                >
                            <?php else: ?>
                                <div class="medicine-photo d-flex align-items-center justify-content-center">
                                    <i class="bi bi-capsule text-secondary"
                                       style="font-size: 60px;"></i>
                                </div>
                            <?php endif; ?>
                            <div class="card-body px-2 pb-2">
                                <h6 class="fw-bold mb-1">
                                    <?= htmlspecialchars($row['namaobat']) ?>
                                </h6>
                                <p class="text-muted mb-1">
                                    <?= htmlspecialchars($row['namamerk'] ?? '-') ?>
                                </p>
                                <p class="price mb-0">
                                    Rp <?= number_format((float) $row['harga'], 0, ',', '.') ?>
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        Belum ada data obat yang tersedia.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <!-- CALL TO ACTION -->
    <section class="bg-primary text-white rounded-3 p-4 text-center mb-4">
        <h4 class="fw-bold">Butuh Informasi Lebih Lanjut?</h4>
        <p class="mb-3">
            Hubungi KlinikMariescha untuk mendapatkan informasi
            mengenai layanan dan jadwal pemeriksaan.
        </p>
        <a href="index.php?module=landing&action=kontak"
           class="btn btn-light text-primary fw-semibold">
            <i class="bi bi-telephone"></i>
            Hubungi Kami
        </a>
    </section>
</div>
<?php
require_once __DIR__ . '/../component/landing/footer.php';
require_once __DIR__ . '/../component/footerjs.php';
?>
