<?php
class Hewan {
    protected $nama;
    protected $usia;

    public function __construct($nama, $usia) {
        $this->nama = $nama;
        $this->usia = $usia;
    }

    protected function getInfo() {
        return "{$this->nama} berusia {$this->usia} tahun";
    }

    public function bersuara() {
        return "Hewan bersuara";
    }
}

class Kucing extends Hewan {
    public function getDeskripsi() {
        // Dapat mengakses protected property dan method dari kelas induk
        return "Kucing: " . $this->getInfo();
    }

    public function bersuara() {
        return "Meong! Meong!";
    }
}

$kucing = new Kucing("Whiskers", 3);
echo $kucing->getDeskripsi(); // Output: Kucing: Whiskers berusia 3 tahun
echo $kucing->bersuara();     // Output: Meong! Meong!
// echo $kucing->nama;         // ERROR: tidak dapat mengakses protected property
?>