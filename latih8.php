<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belajar Operator</title>
</head>
<body>
    <!-- menghitung penjualan bersih -->
    <?php
        echo "<h1>Saya Jolang Alif Khan (A12.2024.07239)</h1>";
        $harga_barang = 150000; // harga barang sebelum diskon
        $diskon = 0.1; // diskon 10%

        // menghitung jumlah diskon
        $jumlah_diskon = $harga_barang * $diskon;

        // menghitung harga setelah diskon
        $harga_setelah_diskon = $harga_barang - $jumlah_diskon;

        echo "<p>Harga Barang Sebelum Diskon: Rp $harga_barang</p>";
        echo "<p>Jumlah Diskon (10%): Rp $jumlah_diskon</p>";
        echo "<p>Harga Setelah Diskon: Rp $harga_setelah_diskon</p>";
    ?>
</body>
</html>