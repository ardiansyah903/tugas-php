<?php
// tiga.php
// Encode array ke JSON

$data = [
    "nama" => "Ardiansyah Teguh",
    "umur" => 20,
    "hobi" => "nim G.231.23.0022"
];

$jsonData = json_encode($data);

echo "Hasil JSON Encode: <br>";
echo $jsonData;
?>
