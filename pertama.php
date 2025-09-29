<?php
// new.php
// Decode JSON ke Array

$jsonString = '{"nama":"Ardiansyah Teguh","umur":20,"hobi":"nim G.231.23.0022"}';

// Decode ke Array
$arr = json_decode($jsonString, true);

echo "Akses dari Array:<br>";
echo "Nama: " . $arr["nama"] . "<br>";
echo "Umur: " . $arr["umur"] . "<br>";
echo "Hobi: " . $arr["hobi"] . "<br>";
?>
