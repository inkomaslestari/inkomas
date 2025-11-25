<?php

include "koneksi.php";
// tangkap parameter yang ada di url dengan variable global $_GET
$idh = $_GET["hapus-id"];

//perintah query sql untuk menampilkan data
$sql = "DELETE FROM tbl_pesan WHERE id_pesan=$idh";
$query = mysqli_query($konek,$sql) or die (mysqli_error($konek));

if($query){
  
    echo "<script type='text/javascript'>alert('Sukses Hapus Data!')</script>";
    echo "<meta http-equiv='refresh' content='2;url=index.php?lihatdata'>";
} else {
    die (mysqli_error($konek));
}

?>