<!DOCTYPE html>
<html>

<body>
    <?php
    $keluarga = array
    (
        "Norman" => array
        (
            "Hardika",
            "Yusuf",
            "Zul"
        ),
        "Gilang" => array
        (
            "Galang"
        ),
        "Hilmi" => array
        (
            "Atek",
            "Alif",
            "Elang"
        )
    );

    echo $keluarga["Norman"][2] . " adalah anggota keluarga Norman";
    ?>
</body>

</html>