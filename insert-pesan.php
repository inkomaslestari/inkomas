<?php
    //include "administrator/koneksi.php"
    include "koneksi.php";

    $nm = $_POST["nama"];
    $em = $_POST["mail"];
    $ps = $_POST["pesan"];

    $sql = "INSERT INTO tbl_pesan(nama,mail,pesan) VALUES('$nm','$em','$ps')";
    $query = mysqli_query($konek,$sql) or die (mysqli_error($konek));

    if ($query) {
        header("location: contact.php?success");
    }
?>