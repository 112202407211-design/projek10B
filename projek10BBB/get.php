<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Latihan PHP</title>
</head>
<body>

    <h2>Form Input</h2>

    <form action="proses.php" method="get">
        
        Nama:
        <input type="text" name="nama" required>
        <br><br>

        Alamat:
        <input type="text" name="alamat" required>
        <br><br>

        No HP:
        <input type="text" name="nohp" required>
        <br><br>

        Umur:
        <input type="number" name="umur" min="1" required>
        <br><br>

        Status:
        <label>
            <input type="radio" name="status" value="Kawin" required> Kawin
        </label>
        <label>
            <input type="radio" name="status" value="Belum Kawin" required> Belum Kawin
        </label>
        <br><br>

        Hobi:
        <label>
            <input type="checkbox" name="hobi[]" value="Membaca"> Membaca
        </label>
        <label>
            <input type="checkbox" name="hobi[]" value="Olah Raga"> Olah Raga
        </label>
        <label>
            <input type="checkbox" name="hobi[]" value="Musik"> Musik
        </label>
        <label>
            <input type="checkbox" name="hobi[]" value="Traveling"> Traveling
        </label>
        <br><br>

        <button type="submit">Kirim</button>

    </form>
</body>
</html>
