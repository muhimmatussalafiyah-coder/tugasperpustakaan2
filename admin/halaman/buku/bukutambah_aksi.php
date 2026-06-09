<?php
include ("../../../koneksi.php");

if(isset($_POST['tomboltambah'])){
    $idbuku = $_POST['idbuku'];
    $judul = $_POST['judul'];
    $pengarang = $_POST['pengarang'];
    $penerbit = $_POST['penerbit'];

    $sql = "INSERT INTO tbl_buku (idbuku, judul, pengarang, penerbit) 
            VALUE ('$idbuku', '$judul', '$pengarang', '$penerbit')";
    $query =  mysqli_query($db, $sql);

    if($query){
        header('location:../../index.php?page=buku&status=sukses');
    }else{
        header('location:../../index.php?page=buku&status=gagal');
    }
}else{
    die("Akses dilarang...!!!");
}
?>