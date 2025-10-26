<!DOCTYPE html>
<html>

<body>

    <?php
    function generateHtmlTable(array $data, array $headers = []): string
    {
        if (empty($data)) {
            return "<p>No data to display.</p>";
        }

        $html = '<table border="1" cellpadding="5" cellspacing="0">';
        $html .= '<thead><tr>';

        if (empty($headers)) {
            foreach (array_keys($data[0]) as $header) {
                $html .= '<th>' . htmlspecialchars($header) . '</th>';
            }
        } else {
            foreach ($headers as $header) {
                $html .= '<th>' . htmlspecialchars($header) . '</th>';
            }
        }

        $html .= '</tr></thead>';

        $html .= '<tbody>';
        foreach ($data as $row) {
            $html .= '<tr>';
            foreach ($row as $cell) {
                $html .= '<td>' . htmlspecialchars($cell) . '</td>';
            }
            $html .= '</tr>';
        }
        $html .= '</tbody>';

        $html .= '</table>';

        return $html;
    }

    $data = [
        ["Nama" => "Gilang", "Kelas" => "PGWEB A", "Nilai" => 80],
        ["Nama" => "Khansa", "Kelas" => "PGWEB A", "Nilai" => 95],
        ["Nama" => "Ivan", "Kelas" => "PGWEB A", "Nilai" => 84],
        ["Nama" => "Destrin", "Kelas" => "PGWEB A", "Nilai" => 90],
        ["Nama" => "Rafli", "Kelas" => "PGWEB A", "Nilai" => 90],
        ["Nama" => "Ais", "Kelas" => "PGWEB A", "Nilai" => 87],
        ["Nama" => "Indra", "Kelas" => "PGWEB A", "Nilai" => 90],
        ["Nama" => "Faiz", "Kelas" => "PGWEB A", "Nilai" => 88],
        ["Nama" => "Hanny", "Kelas" => "PGWEB A", "Nilai" => 89],
        ["Nama" => "Eva", "Kelas" => "PGWEB A", "Nilai" => 95],
        ["Nama" => "Athila", "Kelas" => "PGWEB A", "Nilai" => 88],
        ["Nama" => "Muti", "Kelas" => "PGWEB A", "Nilai" => 87],
        ["Nama" => "Norman", "Kelas" => "PGWEB B", "Nilai" => 90],
        ["Nama" => "Ezra", "Kelas" => "PGWEB B", "Nilai" => 90],
        ["Nama" => "Hardika", "Kelas" => "PGWEB B", "Nilai" => 88],
        ["Nama" => "Zul", "Kelas" => "PGWEB B", "Nilai" => 87],
        ["Nama" => "Yusuf", "Kelas" => "PGWEB B", "Nilai" => 86],
        ["Nama" => "Hilmi", "Kelas" => "PGWEB B", "Nilai" => 85],
        ["Nama" => "Atek", "Kelas" => "PGWEB B", "Nilai" => 80],
        ["Nama" => "Elang", "Kelas" => "PGWEB B", "Nilai" => 90],
        ["Nama" => "Ratih", "Kelas" => "PGWEB B", "Nilai" => 90],
        ["Nama" => "Manda", "Kelas" => "PGWEB B", "Nilai" => 90],
    ];

    echo generateHtmlTable($data);
    ?>

</body>

</html>