<?php
class RekeningBank {
    private $saldo;
    private $nomorRekening;
    private $pemilik;

    public function __construct($nomorRekening, $pemilik, $saldoAwal = 0) {
        $this->nomorRekening = $nomorRekening;
        $this->pemilik = $pemilik;
        $this->saldo = $saldoAwal;
    }

    public function getSaldo() {
        return $this->saldo;
    }

    public function setor($jumlah) {
        if ($jumlah > 0) {
            $this->saldo += $jumlah;
            return true;
        }
        return false;
    }

    public function tarik($jumlah) {
        if ($jumlah > 0 && $jumlah <= $this->saldo) {
            $this->saldo -= $jumlah;
            return true;
        }
        return false;
    }

    private function validasiPin($pin) {
        // Logika validasi internal
        return strlen($pin) === 6;
    }
}

$rekening = new RekeningBank("1234567890", "Andi Prasetyo", 1000000);
echo $rekening->getSaldo(); // Output: 1000000
$rekening->setor(500000);
echo $rekening->getSaldo(); // Output: 1500000
// $rekening->saldo = 10000000; // ERROR: tidak dapat mengakses private property
// $rekening->validasiPin("123456"); // ERROR: tidak dapat mengakses private method
?>