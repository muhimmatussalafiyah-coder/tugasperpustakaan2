<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan | SMK Negeri 1 Sayung</title>
</head>
<body>
    <h3>Form Tambah Petugas</h3>
    <br>
    <form action="halaman/petugas/petugastambah_aksi.php" method="post">
        <table>
            <tr>
                <td>ID Petugas</td>
                <td><input type="text" name="idpetugas" placehorder="Masukkan ID petugas"></td>
            </tr>
            <tr>
                <td>Nama Petugas</td>
                <td><input type="text" name="nama" placehorder="Masukkan Nama Petugas"></td>
            </tr>
            <tr>
                <td>Nomer hp</td>
                <td><input type="text" name="hp" placehorder="Masukkan hp"></td>
            </tr>
            <tr>
                <td>Username</td>
                <td><input type="text" name="username" placehorder="Masukkan Username"></td>
            </tr>
            <tr>
                <td>Password</td>
                <td><input type="text" name="pass" placehorder="Masukkan Password"></td>
            </tr>
            <tr>
            <tr>
                <td></td>
                <td><input type="submit" name="tomboltambah" value="Tambah"></td>
            </tr>
        </table>
    </form>
</body>
</html>