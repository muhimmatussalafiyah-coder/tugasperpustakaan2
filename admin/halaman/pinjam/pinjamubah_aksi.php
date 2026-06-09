<?php
include("../../../koneksi.php");

if(isset($_POST['tombolubah'])){

   $idpinjam = $_POST['idpinjam'];
   $idpetugas = $_POST['idpetugas'];
   $idsiswa = $_POST['idsiswa'];
   $idbuku = $_POST['idbuku'];
   $waktupinjam = $_POST['waktupinjam'];

   $sql = "UPDATE tbl_peminjaman SET idpinjam='$idpinjam', 
           idpetugas='$idpetugas',
           idsiswa='$idsiswa', 
           idbuku='$idbuku', 
           waktupinjam='$waktupinjam'
           WHERE idpinjam='$idpinjam'";
   $query = mysqli_query($db, $sql);

   if( $query ){
      header('Location: ../../index.php?page=pinjam&status=sukses');
   }else{
      header('Location: ../../index.php?page=pinjamubah&status=gagal');
   }
}else{
   die("Akses dilarang...!");
}
?>