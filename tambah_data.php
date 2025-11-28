<?php
    require("function.php");


    $error = "";
    if(isset($_POST['tombol_login'])){
       
        if(login($_POST) == 1){
            header("Location: index.php");
            exit;
        }else{
            $error = login($_POST);
        }
     
    }






    // kita akan cek dulu ketika tombol submit ditekan
    if(isset($_POST['tombol_submit'])){
        //  var_dump($_POST);


        // ==============
        // CARA PERTAMA
        // ==============


        // $nim = $_POST['nim'];
        // $nama = $_POST['nama'];
        // $email = $_POST['email'];
        // $jurusan = $_POST['jurusan'];
        // $gambar = $_POST['gambar'];


        // $query = "INSERT INTO mahasiswa (nim, nama, email, jurusan, gambar)
        //           VALUES ('$nim', '$nama', '$email', '$jurusan', '$gambar')
        //          ";


        // $result = mysqli_query($conn, $query);


        // if($result){
            // echo "
            //     <script>
            //         alert('Data berhasil ditambahkan ke database!');
            //         document.location.href = 'index.php';
            //     </script>
            // ";
        // }else{
        //     echo "
        //         <script>
        //             alert('Data gagal ditambahkan ke database!');
        //             document.location.href = 'index.php';
        //         </script>
        //     ";
        // }




        // ==============
        // CARA KEDUA
        // ==============
        if(tambah_data($_POST) > 0){
            echo "
                <script>
                    alert('Data berhasil ditambahkan ke database!');
                    document.location.href = 'index.php';
                </script>
            ";
        }else{
            echo "
                <script>
                    alert('Data gagal ditambahkan ke database!');
                    document.location.href = 'index.php';
                </script>
            ";
        }
    }


?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>


    <!-- NAVBAR SECTION START  -->
    <nav class="navbar navbar-expand-lg navbar-light white bg-primary">
        <div class="container">
            <a class="navbar-brand text-white" href="#">PERPUSTAKAAN ANGGREK</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                <a class="nav-link active text-white" aria-current="page" href="#">Data Buku</a>
                </li>
                <li class="nav-item">
                <a class="nav-link text-white" href="#">Link</a>
                </li>
            </ul>
            </div>
        </div>
    </nav>
    <!-- NAVBAR SECTION END  -->
   
    <div class="p-4 container">
        <div class="row">
            <h1 class="mb-2">Tambah Data Buku</h1>
            <a href="index.php" class="mb-2">Kembali</a>
            <div class="col-md-6">
                <form action="" method="POST" enctype="multipart/form-data">
                <!-- <form action="" method="POST"> -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Judul</label>
                        <input type="text" class="form-control" name="judul" id="judul" placeholder="judul" autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama penulis</label>
                        <input type="text" class="form-control" name="nama_penulis" id="nama_penulis" placeholder="nama_lengkap" autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">jumlah halaman</label>
                        <input type="text" class="form-control" name="jumlah_halaman" id="jumlah_halaman" placeholder="jumlah_halaman" autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">genre buku</label>
                        <input type="text" class="form-control" name="genre_buku" id="genre_buku" placeholder="genre_buku" autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Gambar</label>
                        <input type="file" class="form-control" name="gambar" id="gambar" require>
                    </div>
                    <div class="mb-3">
                        <button type="submit" name="tombol_submit" class="btn-sm btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>