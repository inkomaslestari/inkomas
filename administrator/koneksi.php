<?php
$server = "localhost"; //nama server 127.0.0.1
$user = "root"; //user yang dipakai
$pass = ""; //password yang di pakai
$database = "pesan-inkomas"; // database yang dipakai

//lakukan perintah koneksi data base
$konek = mysqli_connect($server,$user,$pass,$database);

// cek apakah koneksi berhasil
// if($konek){
//     echo "sukses konek ke database";
// } else{
//     die(mysqli_connect_error());
// }
?>