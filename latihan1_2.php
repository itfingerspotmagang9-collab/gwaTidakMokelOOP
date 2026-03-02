<!-- Studi Kasus 2: Sistem Perpustakaan (Tingkat Menengah)
Deskripsi Kasus
Buat sistem manajemen buku di perpustakaan dengan konsep enkapsulasi dan access modifier.

Requirements
Class Buku dengan:

Properti judul, penulis, tahunTerbit (private)
Konstruktor untuk inisialisasi data
Metode getInfo() untuk menampilkan info buku
Getter untuk setiap properti private
Class Perpustakaan dengan:

Array untuk menyimpan kumpulan buku
Method tambahBuku() untuk menambahkan buku
Method tampilkanSemuaBuku() untuk menampilkan semua buku -->

<?php
class Buku
{
    private $judul;
    private $penulis;
    private $tahunTerbit;

    public function __construct($judul, $penulis, $tahunTerbit)
    {
        $this->judul = $judul;
        $this->penulis = $penulis;
        $this->tahunTerbit = $tahunTerbit;
    }

    public function getInfo() {
        return "Judul Buku : {$this->judul} \nPenulis : {$this->penulis} \n{$this->tahunTerbit}";
    }

    //method getter
    public function getJudul() {
        return $this->judul;
    }

    public function getPenulis() {
        return $this->penulis;
    }

    public function getTahunTerbit() {
        return $this->tahunTerbit;
    }
}