<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Praktikum 2: Static Method</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { border: 1px solid #ccc; padding: 20px; margin-bottom: 20px; border-radius: 5px; }
        input, select, button { padding: 8px; margin: 5px 0; }
    </style>
</head>
<body>

<?php
class Matematika {
    // Method kali dan bagi (dari contoh soal)
    public static function kali($a, $b) {
        return $a * $b;
    }

    public static function bagi($a, $b) {
        if ($b == 0) return "Tidak bisa dibagi dengan nol";
        return $a / $b;
    }

    // Tambahan method: Tambah() dan Kurang()
    public static function tambah($a, $b) {
        return $a + $b;
    }

    public static function kurang($a, $b) {
        return $a - $b;
    }

    // Fungsi untuk menghitung luas persegi
    public static function luas_persegi($sisi) {
        return $sisi * $sisi;
    }
}
?>

<div class="container">
    <h2>Kalkulator Sederhana (Method Tambah, Kurang, Kali, Bagi)</h2>
    <form method="post">
        <label>Angka 1:</label><br>
        <input type="number" step="any" name="angka1" required>
        <br>
        <label>Angka 2:</label><br>
        <input type="number" step="any" name="angka2" required>
        <br>
        <label>Operasi:</label><br>
        <select name="operasi">
            <option value="tambah">Tambah (+)</option>
            <option value="kurang">Kurang (-)</option>
            <option value="kali">Kali (*)</option>
            <option value="bagi">Bagi (/)</option>
        </select>
        <br><br>
        <button type="submit" name="hitung_kalkulator">Hitung</button>
    </form>

    <?php
    if (isset($_POST['hitung_kalkulator'])) {
        $a = $_POST['angka1'];
        $b = $_POST['angka2'];
        $operasi = $_POST['operasi'];

        echo "<h3>Hasil:</h3>";
        if ($operasi == 'tambah') {
            echo "<b>$a + $b = " . Matematika::tambah($a, $b) . "</b>";
        } elseif ($operasi == 'kurang') {
            echo "<b>$a - $b = " . Matematika::kurang($a, $b) . "</b>";
        } elseif ($operasi == 'kali') {
            echo "<b>$a * $b = " . Matematika::kali($a, $b) . "</b>";
        } elseif ($operasi == 'bagi') {
            echo "<b>$a / $b = " . Matematika::bagi($a, $b) . "</b>";
        }
    }
    ?>
</div>

<div class="container">
    <h2>Hitung Luas Persegi</h2>
    <form method="post">
        <label>Sisi:</label><br>
        <input type="number" step="any" name="sisi" required>
        <br><br>
        <button type="submit" name="hitung_luas">Hitung Luas</button>
    </form>

    <?php
    if (isset($_POST['hitung_luas'])) {
        $sisi = $_POST['sisi'];
        echo "<h3>Hasil Luas Persegi:</h3>";
        echo "<b>Luas persegi dengan sisi $sisi = " . Matematika::luas_persegi($sisi) . "</b>";
    }
    ?>
</div>

</body>
</html>
