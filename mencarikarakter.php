<html>
<body>
    <h2>Mencari Karakter di Dalam String</h2>

    <?php
    $teks = "Halo semuanya, selamat belajar PHP!";
    $kataCari = "belajar";

    $posisi = strpos($teks, $kataCari);

    if ($posisi !== false) {
        echo "Kata '<b>$kataCari</b>' ditemukan pada posisi ke-$posisi.";
    } else {
        echo "Kata '<b>$kataCari</b>' tidak ditemukan dalam teks.";
    }
    ?>
</body>
</html>