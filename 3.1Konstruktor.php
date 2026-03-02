<?php
class Mahasiswa {
    public $nama;
    public $nim;
    public $jurusan;

    // Konstruktor dengan parameter
    public function __construct($nama, $nim, $jurusan) {
        $this->nama = $nama;
        $this->nim = $nim;
        $this->jurusan = $jurusan;
    }

    public function getInfo() {
        return "Mahasiswa: {$this->nama} ({$this->nim}) - {$this->jurusan}";
    }
}

// Membuat objek menggunakan konstruktor
$mahasiswa1 = new Mahasiswa("Budi Santoso", "2023001", "Teknik Informatika");
$mahasiswa2 = new Mahasiswa("Siti Aminah", "2023002", "Sistem Informasi");

echo $mahasiswa1->getInfo()."\n"; // Output: Mahasiswa: Budi Santoso (2023001) - Teknik Informatika
echo $mahasiswa2->getInfo()."\n"; // Output: Mahasiswa: Siti Aminah (2023002) - Sistem Informasi