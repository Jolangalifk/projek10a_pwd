<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>While - PHP</title>
</head>
<body>
    <?php
        echo "<h2>Saya Jolang Alif Khan (A12.2024.07239)</h2>";
        echo "<h1>Contoh Penggunaan Looping While dalam PHP</h1>";
        $count = 0;

        echo "<p>Menggunakan loop while untuk mencetak angka dari 1 hingga 5:</p>";
        while ($count <= 5) {
            echo "<p>Angka: $count</p>";
            $count++;
        }
    ?>
</body>
</html>