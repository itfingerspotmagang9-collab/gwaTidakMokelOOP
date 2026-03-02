<?php
class Mobil {
    public $merk;
    public $warna;
    public $kecepatanMaksimal;

    public function melaju() {
        return "Mobil {$this->merk} sedang melaju!";
    }

    public function mengerem() {
        return "Mobil {$this->merk} telah berhenti.";
    }

    public function getInfo() {
        return "Mobil {$this->merk} berwarna {$this->warna}";
    }
}

// Membuat objek pertama
$mobil1 = new Mobil();
$mobil1->merk = "Toyota";
$mobil1->warna = "Hitam";
$mobil1->kecepatanMaksimal = 200;

echo $mobil1->getInfo()."\n"; // Output: Mobil Toyota berwarna Hitam
echo $mobil1->melaju()."\n";  // Output: Mobil Toyota sedang melaju!

// Membuat objek kedua
$mobil2 = new Mobil();
$mobil2->merk = "Honda";
$mobil2->warna = "Putih";
$mobil2->kecepatanMaksimal = 180;

echo $mobil2->getInfo()."\n"; // Output: Mobil Honda berwarna Putih
?>