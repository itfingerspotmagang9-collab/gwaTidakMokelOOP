<?php
/*
Requirements
Buat class Pegawai dengan properti:

nama (string)
nip (string)
gajiPokok (float)
Buat metode untuk:

Menampilkan informasi lengkap pegawa (getInfo())
Menghitung gaji total dengan bonus 10% (hitungGajiTotal())
Buat minimal 2 objek Pegawai dan tampilkan informasinya
*/

class Pegawai
{
    public $nama;
    public $nip;
    public $gajiPokok;

    public $bonus;

    public function __construct($nama, $nip, $gajiPokok, $bonus)
    {
        $this->nama = $nama;
        $this->nip = $nip;
        $this->gajiPokok = $gajiPokok;
        $this->bonus = $bonus;
    }

    public function hitungGajiTotal()
    {
        $this->bonus *= $this->gajiPokok;
        $gajiTotal = $this->bonus + $this->gajiPokok;
        return $gajiTotal;
    }

    public function getInfo()  {
        return "Nama : {$this->nama} \nNIP : {$this->nama} \nTotal Gaji : ". $this->hitungGajiTotal()."\n\n";
    }
}

$pegawai1 = new Pegawai("Arya Gumelar", "1287326492", 1000000, 0.1);
$pegawai2 = new Pegawai("Ratna Susanti", "1892518254", 1000000, 0.5);

echo $pegawai1->getInfo();
echo $pegawai2->getInfo();