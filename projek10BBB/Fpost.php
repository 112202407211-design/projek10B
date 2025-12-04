<!DOCTYPE html>
<html>
<head>
    <title>Latihan PHP</title>
</head>
<body>
    <h2>Form Input</h2>
    <form action="proses.php" method="post">
        Nama: <input type="text" name="nama"><br><br>
        Alamat: <input type="text" name="alamat"><br><br>

        <!-- Tambahan sesuai tugas -->
        No HP: <input type="text" name="nohp"><br><br>
        Umur: <input type="number" name="umur"><br><br>

        Status:
        <input type="radio" name="status" value="Kawin"> Kawin
        <input type="radio" name="status" value="Belum Kawin"> Belum Kawin
        <br><br>

        Hobi:
        <input type="checkbox" name="hobi[]" value="Membaca"> Membaca
        <input type="checkbox" name="hobi[]" value="Olah Raga"> Olah Raga
        <input type="checkbox" name="hobi[]" value="Musik"> Musik
        <input type="checkbox" name="hobi[]" value="Traveling"> Traveling
        <br><br>

        <button type="submit">Kirim</button>
    </form>
</body>
</html>
