<?php
class KoneksiDatabase {
    private $namaDatabase;
    private $koneksi;

    public function __construct($namaDatabase) {
        $this->namaDatabase = $namaDatabase;
        $this->koneksi = "Terhubung ke {$namaDatabase}";
        echo "Koneksi ke {$namaDatabase} telah dibuat.<br>";
    }

    public function query($sql) {
        return "Menjalankan query: {$sql}";
    }

    public function __destruct() {
        echo "Koneksi ke {$this->namaDatabase} telah ditutup.";
        // Di sini Anda dapat menambahkan kode untuk menutup koneksi aktual
    }
}

// Penggunaan objek dengan destruktor
$db = new KoneksiDatabase("Database Akademik");
echo $db->query("SELECT * FROM mahasiswa") . "<br>";
// Ketika skrip berakhir, destruktor akan dipanggil secara otomatis
?>