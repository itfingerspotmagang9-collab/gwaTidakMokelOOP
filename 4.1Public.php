<?php
class Produk {
    public $nama;      // Dapat diakses dari mana saja
    public $harga;     // Dapat diakses dari mana saja
    private $stok;     // Hanya dapat diakses di dalam kelas ini

    public function __construct($nama, $harga, $stok) {
        $this->nama = $nama;
        $this->harga = $harga;
        $this->stok = $stok;
    }

    public function getStok() {
        // Metode publik untuk mengakses properti private
        return $this->stok;
    }

    public function kurangiStok($jumlah) {
        if ($jumlah <= $this->stok) {
            $this->stok -= $jumlah;
            return true;
        }
        return false;
    }
}

$produk = new Produk("Laptop", 5000000, 10);
echo $produk->nama;      // Berfungsi: public property
echo $produk->getStok(); // Berfungsi: public method
// echo $produk->stok;   // ERROR: tidak dapat mengakses private property
?>