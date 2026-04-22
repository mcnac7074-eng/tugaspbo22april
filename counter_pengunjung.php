<?php

class Pengunjung {

    public static $jumlah = 0;

    public function __construct() {
        self::$jumlah++;
    }

    // Menambahkan method reset sesuai instruksi
    public static function reset() {
        self::$jumlah = 0;
    }

}

// Mengubah jumlah objek menjadi 5
$p1 = new Pengunjung();
$p2 = new Pengunjung();
$p3 = new Pengunjung();
$p4 = new Pengunjung();
$p5 = new Pengunjung();

// Menampilkan hasil sebelum di reset
echo "Jumlah Pengunjung sebelum di reset: " . Pengunjung::$jumlah . "<br>\n";

// Memanggil method reset
Pengunjung::reset();

// Menampilkan hasil sesudah di reset
echo "Jumlah Pengunjung sesudah di reset: " . Pengunjung::$jumlah . "<br>\n";

?>
