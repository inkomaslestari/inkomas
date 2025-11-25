<?php
    session_start();

    session_start(); //melepas variebel sesi
    session_destroy(); //menonaktifkan sesi yang sedang aktif

    //arahkan kembali ke halaman index.php atau login.php
    header("location: login.php");
?>