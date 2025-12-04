<!DOCTYPE html>
<html lang="en">
<head>
    <title>Hasil input GET</title>
</head>
<body>

<h2>Data yang dikirim dengan metode GET </h2>

<?php
$nama   = isset($_GET['nama']) ? $_GET['nama'] : '';
$alamat = isset($_GET['alamat']) ? $_GET['alamat'] : '';
$nohp   = isset($_GET['nohp']) ? $_GET['nohp'] : '';
$umur   = isset($_GET['umur']) ? $_GET['umur'] : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';
$hobi   = isset($_GET['hobi']) ? $_GET['hobi'] : [];

echo "<h2>Hasil Input</h2>";
echo "Nama: $nama <br>";
echo "Alamat: $alamat <br>";
echo "No HP: $nohp <br>";
echo "Umur: $umur <br>";
echo "Status: $status <br>";

echo "Hobi: ";
if (!empty($hobi)) {
    echo implode(", ", $hobi);
} else {
    echo "Tidak ada";
}
?>

</body>
</html>
