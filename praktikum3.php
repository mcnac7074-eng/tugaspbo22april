<?php

class Produk {
    // Properti static sesuai spesifikasi
    public static $jumlahProduk = 0;
    
    // 1. Tambahkan: nama produk, harga
    public $namaProduk;
    public $harga;

    // Constructor untuk inisialisasi properti
    public function __construct($namaProduk, $harga) {
        $this->namaProduk = $namaProduk;
        $this->harga = $harga;
        
        // Memanggil method tambahProduk setiap kali objek baru dibuat
        $this->tambahProduk();
    }

    // Method sesuai spesifikasi
    public function tambahProduk() {
        self::$jumlahProduk++;
    }

    // Method bantuan untuk menampilkan informasi produk
    public function tampilkanInfo() {
        echo "- " . $this->namaProduk . " (Rp " . number_format($this->harga, 0, ',', '.') . ")<br>";
    }
}

class Transaksi {
    // Final method sesuai spesifikasi
    final public function prosesTransaksi() {
        echo "Status: <b>Transaksi diproses dengan sukses!</b><br>";
    }
}

// ==========================================
// PROGRAM UTAMA (Tugas Mahasiswa)
// ==========================================

echo "<h2>Sistem Produk Sederhana</h2>";

// 2. Buat minimal 3 produk
echo "<h3>Daftar Produk:</h3>";
$produk1 = new Produk("Laptop ASUS ROG", 25000000);
$produk2 = new Produk("iPhone 15 Pro", 20000000);
$produk3 = new Produk("Logitech MX Master 3S", 1500000);

// Menampilkan daftar produk yang dibuat
$produk1->tampilkanInfo();
$produk2->tampilkanInfo();
$produk3->tampilkanInfo();
echo "<br>";

// 3. Tampilkan total produk
echo "<div style='background:#f0f0f0; padding:10px; display:inline-block;'>";
echo "<b>Total Produk yang Dibuat: " . Produk::$jumlahProduk . "</b>";
echo "</div><hr>";

// 4. Simulasikan transaksi
echo "<h3>Simulasi Transaksi:</h3>";
$transaksi = new Transaksi();

echo "<i>Mencoba membeli " . $produk1->namaProduk . "...</i><br>";
$transaksi->prosesTransaksi();
echo "<br>";

echo "<i>Mencoba membeli " . $produk2->namaProduk . "...</i><br>";
$transaksi->prosesTransaksi();

?>
