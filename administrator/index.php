<?php
    session_start();

    //jika sesi tidak ada atau sesi tidak dikenali
    if (empty($_SESSION["tiket_user"])) {
        // arahkan kembali ke halaman login
        header("location: login.php");
    }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Dashboard - news</title>
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="theme/css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="sb-nav-fixed">
       <!-- Navabar.php -->
       <?php include "pages/navbar.php";?>
        <div id="layoutSidenav">

         <!-- Sidebar.php -->
         <?php include "pages/sidebar.php";?>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">

                        <?php 
                            if (isset($_GET["tambahdata"])) {
                                echo "<h1>Tambah Data </h1>";
                            } else if (isset($_GET["lihatdata"])) {
                                echo "<h1>Lihat Data </h1>";
                            } else if (isset($_GET["edit-id"])) {
                                echo "<h1>Edit Data </h1>";
                            } else {
                                echo "<h1 class='mt-4'>Dashboard</h1>"; }
                        
                        ?>
                        

                     <!-- Membuat halaman Dinamis (Dynamic Pages) -->
                     <?php 
                        if (isset($_GET["tambahdata"])) {
                            include "input-data.php";
                        } elseif (isset($_GET["lihatdata"])){
                            include "tampil-data.php";
                        } elseif (isset($_GET["edit-id"])){
                            include "edit-data.php";
                        } else {
                            include "pages/home.php";
                        }
                        
                     ?>
                    </div>
                </main>

         <!-- footer.php -->
            <?php include "pages/footer.php";?>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="theme/js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="theme/assets/demo/chart-area-demo.js"></script>
        <script src="theme/assets/demo/chart-bar-demo.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="theme/js/datatables-simple-demo.js"></script>
    </body>
</html>
