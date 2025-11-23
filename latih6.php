<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struktur Keputusan Kondisi (if, else, elseif)</title>
</head>
<body>
    <?php
        echo "<h2>Saya Jolang Alif Khan (A12.2024.07239)</h2>";
        echo "<h1>Contoh Struktur Keputusan Kondisi dalam PHP</h1>";
        $nilai = 75;

        if ($nilai >= 85) {
            echo "<p>Nilai: $nilai - Predikat: A</p>";
        } elseif ($nilai >= 70) {
            echo "<p>Nilai: $nilai - Predikat: B</p>";
        } elseif ($nilai >= 55) {
            echo "<p>Nilai: $nilai - Predikat: C</p>";
        } elseif ($nilai >= 40) {
            echo "<p>Nilai: $nilai - Predikat: D</p>";
        } else {
            echo "<p>Nilai: $nilai - Predikat: E</p>";
        }
    ?>
</body>
</html>