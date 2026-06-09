<?php
include ("../../../koneksi.php");

if(isset($_POST['tomboltambah'])){
    $idpetugas = $_POST['idpetugas'];
    $namapetugas = $_POST['nama'];
    $hp = $_POST['hp'];
    $username = $_POST['username'];
    $password = $_POST['pass'];

    $sql = "INSERT INTO tbl_petugas (idpetugas, namapetugas, hp, username, password) 
            VALUE ('$idpetugas', '$namapetugas', '$hp', '$username', '$password')";
    $query =  mysqli_query($db, $sql);

    if($query){
        header('location:../../index.php?page=petugas&status=sukses');
    }else{
        header('location:../../index.php?page=petugas&status=gagal');
    }
}else{
    die("Akses dilarang...!!!");
}
?>