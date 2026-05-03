<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data</title>
</head>
<body>

<h2>Tambah Data Siswa</h2>

<form action="proses.php" method="post">
    <label>Nama:</label>
    <input type="text" name="nama" required><br><br>

    <label>Usia:</label>
    <input type="number" name="usia" required><br><br>

    <label>Alamat:</label>
    <input type="text" name="alamat" required><br><br>

    <input type="submit" value="Simpan">
</form>

</body>
</html>
