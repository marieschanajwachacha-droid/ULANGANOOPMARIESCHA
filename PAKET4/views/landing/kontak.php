<?php
$judul = 'Kontak';
$zona = 'public';
require_once __DIR__ . '/../component/header.php';
require_once __DIR__ . '/../component/landing/navbar.php';
?>
<main class="container py-5">
    <section class="text-center mb-5">
        <h1 class="fw-bold text-primary">Hubungi KlinikMariescha</h1>
        <p class="text-muted">Kami siap membantu informasi layanan dan jadwal pemeriksaan.</p>
    </section>
    <div class="row justify-content-center g-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100"><div class="card-body text-center p-4">
                <i class="bi bi-geo-alt text-primary fs-1"></i>
                <h5 class="mt-3">Alamat</h5>
                <p class="text-muted mb-0">Silakan hubungi klinik untuk informasi lokasi dan petunjuk arah.</p>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100"><div class="card-body text-center p-4">
                <i class="bi bi-telephone text-primary fs-1"></i>
                <h5 class="mt-3">Telepon</h5>
                <p class="text-muted mb-0">Untuk membuat janji, silakan masuk ke akun dan gunakan menu Pendaftaran Checkup.</p>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100"><div class="card-body text-center p-4">
                <i class="bi bi-clock text-primary fs-1"></i>
                <h5 class="mt-3">Jam Layanan</h5>
                <p class="text-muted mb-0">Jadwal pelayanan mengikuti jadwal praktik dokter yang tersedia.</p>
            </div></div>
        </div>
    </div>
    <div class="text-center mt-4">
        <a href="index.php?module=landing&action=daftardokter" class="btn btn-primary">
            <i class="bi bi-person-badge"></i> Lihat Jadwal Dokter
        </a>
    </div>
</main>
<?php
require_once __DIR__ . '/../component/landing/footer.php';
require_once __DIR__ . '/../component/footerjs.php';
?>