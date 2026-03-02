<?php

class Produk
{
    public $judul, /*pendeklarasian property (variabel didalam class) */
        $penulis,
        $penerbit,
        $harga;
    
        //saat meggunakan costructor cukup memasukkan property kedalam parameternya saja
    public function __construct($judul ="judul", $penulis = "penulis", $penerbit= "penerbit", $harga = 0) {
        $this->judul = $judul;
        $this->penulis = $penulis;
        $this->penerbit = $penerbit;
        $this->harga = $harga;
    }

    //mengembalikan nilai dari class
    public function getLabel() {
        return "$this->judul, $this->penulis, $this->penerbit, $this->harga";
    }
}


//new Produk adalah instance
$produk1 = new Produk("Naruto", "Masashi Kishimoto", "Shonen Jump", 30000);
$produk2 = new Produk("Blue Archive", "Nexon", "Valve", "gratis");

echo "Komik :" . $produk1->getLabel();
echo "<br>";
echo "Game :" . $produk2->getLabel();