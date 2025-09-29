<?php
// kedua.php
// Decode JSON ke Object

$jsonString = '{"nama":"Ardiansyah Teguh","umur":20,"hobi":"nim G.231.23.0022"}';

// Decode ke Object
$obj = json_decode($jsonString);

echo "Akses dari Object:<br>";
echo "Nama: " . $obj->nama . "<br>";
echo "Umur: " . $obj->umur . "<br>";
echo "Hobi: " . $obj->hobi . "<br>";
?>
