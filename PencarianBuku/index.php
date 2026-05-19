<?php
include 'koneksi.php';

$cari = "";

if(isset($_GET['cari'])){
    $cari = $_GET['cari'];

    $query = mysqli_query($conn,
    "SELECT * FROM buku
    WHERE judul LIKE '%$cari%'
    OR penulis LIKE '%$cari%'");
}else{
    $query = mysqli_query($conn,"SELECT * FROM buku");
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Website Pencarian Buku</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f5f5f5;
        }

        .hero{
            background:#0d6efd;
            color:white;
            padding:70px;
            text-align:center;
        }

        img{
            object-fit:cover;
        }

    </style>

</head>
<body>

<div class="hero">

    <h1>Website Pencarian Buku</h1>

    <p>Cari buku favoritmu dengan mudah</p>

    <form method="GET">

        <div class="row justify-content-center">

            <div class="col-md-5">

                <input type="text"
                name="cari"
                class="form-control"
                placeholder="Cari judul atau penulis">

            </div>

            <div class="col-md-2">

                <button class="btn btn-light w-100">
                    Cari
                </button>

            </div>

        </div>

    </form>

    <div class="mt-4">

        <a href="tambah.php"
        class="btn btn-warning">

            Tambah Buku

        </a>

    </div>

</div>

<div class="container mt-5">

    <div class="row">

    <?php

    if(mysqli_num_rows($query) > 0){

        while($data = mysqli_fetch_array($query)){

    ?>

        <div class="col-md-4 mb-4">

            <div class="card shadow">

                <?php if($data['cover'] != ""){ ?>

                <img
                src="cover/<?php echo $data['cover']; ?>"
                height="250">

                <?php } ?>

                <div class="card-body">

                    <h5>
                        <?php echo $data['judul']; ?>
                    </h5>

                    <p>
                        Penulis :
                        <?php echo $data['penulis']; ?>
                    </p>

                    <p>
                        Tahun :
                        <?php echo $data['tahun_terbit']; ?>
                    </p>

                    <a
                    href="detail.php?id=<?php echo $data['id_buku']; ?>"
                    class="btn btn-primary">

                        Detail Buku

                    </a>

                </div>

            </div>

        </div>

    <?php

        }

    }else{

        echo "
        <div class='alert alert-warning'>
            Data buku belum ada
        </div>
        ";

    }

    ?>

    </div>

</div>

</body>
</html>