<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan | SMK Negeri 1 Sayung</title>
</head>
<body>
    <h3>Form Tambah Siswa</h3>
    <br>
    <form action="halaman/siswa/siswatambah_aksi.php" method="post">
        <table>
            <tr>
                <td>ID siswa</td>
                <td><input type="text" name="idsiswa" placehorder="Masukkan ID Siswa"></td>
            </tr>
            <tr>
                <td>NIS</td>
                <td><input type="text" name="nis" placehorder="Masukkan NIS"></td>
            </tr>
            <tr>
                <td>Nama Siswa</td>
                <td><input type="text" name="nama" placehorder="Masukkan Nama Siswa"></td>
            </tr>
            <tr>
                <td>Kelas</td>
                <td><input type="text" name="kelas" placehorder="Masukkan Kelas"></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td><input type="text" name="alamat" placehorder="Masukkan Alamat"></td>
            </tr>
            <tr>
                <td>HP</td>
                <td><input type="text" name="hp" placehorder="Masukkan hp"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="tomboltambah" value="Tambah"></td>
            </tr>
        </table>
    </form>
</body>
</html>