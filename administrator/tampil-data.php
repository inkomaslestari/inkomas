
    <h4>Daftar Nama Karyawan</h4>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                   
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Pesan</th>
                   
                    
                    <?php
                        if($_SESSION["tiket_level"] == "Administrator"){
                            echo "<th colspan='2'>Aksi</th>";
                        }
                        ?>
                </tr>
            </thead>
            <tbody>
                <?php
                    include "koneksi.php";

                    //perintah query wql untuk menampilkan data
                    $sql = "SELECT * FROM tbl_pesan ";
                    $query = mysqli_query($konek,$sql) or die (mysqli_error($konek));

                    $no_urut = 1;
                    //tarik data dari database dengan perintah mysqli_fetch_array
                    //sekaligus lakukan perulangan (looping) dengan while
                    while($data = mysqli_fetch_array($query)){

                        //echo "<pre>";
                        //print_r($data);
                        //echo "</pre>";

                        //deklarasikan kedalam variebel

                      

                        // ini diambil dari nama kolom yang ada di tabel di database
                        $id = $data["id_pesan"];
                        $nm = $data["nama"];
                        $em = $data["mail"];
                        $ps = $data["pesan"];

                

                     

                        //jika status user level administrator tampilkan edit dan hapus
                        if($_SESSION["tiket_level"] == "Administrator"){
                            echo "<tr>
                                <td>$no_urut</td>
                                
                                <td>$nm</td>
                                <td>$em</td>
                                <td>$ps</td>
                             
                                <td><a href='hapus-data.php?hapus-id=$id'>Hapus</a></td>
                                 <td><a href='mailto:$em'>balas</a></td>
                            </tr>";
                        } else{
                            echo "<tr>
                                <td>$no_urut</td>
                                
                                <td>$nm</td>
                                <td>$em</td>
                                <td>$ps</td>
                               
                            </tr>";
                        }
                        
                            $no_urut++;
                    }
                ?>
                
            </tbody>
        </table >
    </div>

    