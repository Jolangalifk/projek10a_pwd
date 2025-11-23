<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan PHP</title>
</head>

<body>
    Kapal asing, Silahkan identifikasi diri Anda! <br>
    <?php
    $namaA = "Jolang";
    $namaB = "Alif";
    $namaC = "Khan";
    ?>
    <b>Ini adalah kapal Federasi Planet USS Enterprise.</b><br>
    <?php
    print "Kami adalah awak kapal USS Enterprise, dipimpin oleh Kapten $namaA $namaB $namaC. <br>";
    print "Kami datang dengan maksud damai dan ingin menjalin persahabatan dengan planet Anda.";
    echo "<br>";
    echo "saya", $namaA, " ", $namaB, " ", $namaC, ", dari kapal USS Enterprise.";
    ?>
</body>

</html>