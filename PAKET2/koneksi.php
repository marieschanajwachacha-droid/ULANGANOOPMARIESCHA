<?php

class Koneksi
{
    private $server   = 'localhost';
    private $user     = 'root';
    private $pass     = '';
    private $database = 'klinikpaket2mariescha';

    protected $koneksi;

    public function __construct()
    {
        try {
            $this->koneksi = new mysqli(
                $this->server,
                $this->user,
                $this->pass,
                $this->database
            );
            $this->koneksi->set_charset("utf8mb4");
        } catch (mysqli_sql_exception $e) {
            die("Koneksi ke database gagal: " . $e->getMessage());
        }
    }

    public function cekKoneksi()
    {
        if ($this->koneksi && $this->koneksi->ping()) {
            echo "Koneksi Berhasil";
        } else {
            echo "Koneksi Gagal";
        }
    }

    public function getKoneksi()
    {
        return $this->koneksi;
    }
}

$database = new Koneksi();
return $database->getKoneksi();
