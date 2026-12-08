CREATE DATABASE IF NOT EXISTS klinikpaket4mariescha
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE klinikpaket4mariescha;

CREATE TABLE IF NOT EXISTS `user` (
    iduser INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    namauser VARCHAR(100) NOT NULL,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nohp VARCHAR(20) NULL,
    alamat VARCHAR(255) NULL,
    foto VARCHAR(255) NULL,
    dibuat_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pasien (
    idpasien INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    namapasien VARCHAR(100) NOT NULL,
    username VARCHAR(100) NULL,
    nohp VARCHAR(20) NULL,
    alamat VARCHAR(255) NULL,
    foto VARCHAR(255) NULL,
    dibuat_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_pasien_nama (namapasien)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS dokter (
    iddokter INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    namadokter VARCHAR(100) NOT NULL,
    spesialis VARCHAR(100) NULL,
    nohp VARCHAR(20) NULL,
    alamat VARCHAR(255) NULL,
    foto VARCHAR(255) NULL,
    dibuat_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_dokter_nama (namadokter)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS merk (
    idmerk INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    namamerk VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS kategori (
    idkategori INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    namakategori VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS obat (
    idobat INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    idmerk INT UNSIGNED NOT NULL,
    idkategori INT UNSIGNED NOT NULL,
    namaobat VARCHAR(150) NOT NULL,
    harga INT UNSIGNED NOT NULL DEFAULT 0,
    tanggalstok DATE NULL,
    stok INT UNSIGNED NOT NULL DEFAULT 0,
    foto VARCHAR(255) NULL,
    INDEX idx_obat_nama (namaobat),
    CONSTRAINT fk_obat_merk FOREIGN KEY (idmerk)
        REFERENCES merk(idmerk) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_obat_kategori FOREIGN KEY (idkategori)
        REFERENCES kategori(idkategori) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS jadwaldokter (
    idjadwal INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    iddokter INT UNSIGNED NOT NULL,
    haripraktik ENUM('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu') NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    INDEX idx_jadwal_dokter_hari (iddokter, haripraktik),
    CONSTRAINT fk_jadwal_dokter FOREIGN KEY (iddokter)
        REFERENCES dokter(iddokter) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS kunjungan (
    idkunjungan INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    iduser INT UNSIGNED NOT NULL,
    idpasien INT UNSIGNED NOT NULL,
    iddokter INT UNSIGNED NOT NULL,
    idjadwal INT UNSIGNED NOT NULL,
    tanggalkunjungan DATE NOT NULL,
    keluhan TEXT NULL,
    diagnosis TEXT NULL,
    totalkunjungan INT UNSIGNED NOT NULL DEFAULT 0,
    jumlahbayar INT UNSIGNED NOT NULL DEFAULT 0,
    kembalian INT UNSIGNED NOT NULL DEFAULT 0,
    statuspembayaran ENUM('Belum Bayar','Lunas') NOT NULL DEFAULT 'Belum Bayar',
    statuskunjungan ENUM('Proses','Selesai') NOT NULL DEFAULT 'Proses',
    INDEX idx_kunjungan_tanggal (tanggalkunjungan),
    CONSTRAINT fk_kunjungan_user FOREIGN KEY (iduser)
        REFERENCES `user`(iduser) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_kunjungan_pasien FOREIGN KEY (idpasien)
        REFERENCES pasien(idpasien) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_kunjungan_dokter FOREIGN KEY (iddokter)
        REFERENCES dokter(iddokter) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_kunjungan_jadwal FOREIGN KEY (idjadwal)
        REFERENCES jadwaldokter(idjadwal) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pendaftarancheckup (
    idpendaftaran INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    idpasien INT UNSIGNED NOT NULL,
    idjadwal INT UNSIGNED NOT NULL,
    idkunjungan INT UNSIGNED NULL UNIQUE,
    tanggalpengajuan DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    tanggalperiksa DATE NOT NULL,
    keluhan TEXT NOT NULL,
    status ENUM('Menunggu','Disetujui','Ditolak') NOT NULL DEFAULT 'Menunggu',
    catatanadmin TEXT NULL,
    INDEX idx_pendaftaran_status_tanggal (status, tanggalperiksa),
    CONSTRAINT fk_pendaftaran_pasien FOREIGN KEY (idpasien)
        REFERENCES pasien(idpasien) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_pendaftaran_jadwal FOREIGN KEY (idjadwal)
        REFERENCES jadwaldokter(idjadwal) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_pendaftaran_kunjungan FOREIGN KEY (idkunjungan)
        REFERENCES kunjungan(idkunjungan) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS detilkunjungan (
    iddetilkunjungan INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    idkunjungan INT UNSIGNED NOT NULL,
    idobat INT UNSIGNED NOT NULL,
    jumlah INT UNSIGNED NOT NULL,
    harga INT UNSIGNED NOT NULL,
    subtotal INT UNSIGNED NOT NULL,
    aturanpakai VARCHAR(255) NOT NULL,
    INDEX idx_detil_kunjungan (idkunjungan),
    CONSTRAINT fk_detil_kunjungan FOREIGN KEY (idkunjungan)
        REFERENCES kunjungan(idkunjungan) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_detil_obat FOREIGN KEY (idobat)
        REFERENCES obat(idobat) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;