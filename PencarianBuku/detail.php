<?php
include 'koneksi.php';

if(!isset($_GET['id'])){
    echo "ID buku tidak ditemukan";
    exit;
}

$id = $_GET['id'];

$query = mysqli_query($conn,
"SELECT * FROM buku
JOIN kategori
ON buku.id_kategori = kategori.id_kategori
WHERE id_buku='$id'");

$data = mysqli_fetch_array($query);

if(!$data){
    echo "Data buku tidak ditemukan";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Detail Buku</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

    <div class="row">

        <div class="col-md-4">

            <?php if($data['cover'] != ""){ ?>

            <img
            src="cover/<?php echo $data['cover']; ?>"
            class="img-fluid">

            <?php } ?>

        </div>

        <div class="col-md-8">

            <h2>
                <?php echo $data['judul']; ?>
            </h2>

            <table class="table">

                <tr>
                    <th>Penulis</th>
                    <td><?php echo $data['penulis']; ?></td>
                </tr>

                <tr>
                    <th>Penerbit</th>
                    <td><?php echo $data['penerbit']; ?></td>
                </tr>

                <tr>
                    <th>Tahun</th>
                    <td><?php echo $data['tahun_terbit']; ?></td>
                </tr>

                <tr>
                    <th>Kategori</th>
                    <td><?php echo $data['nama_kategori']; ?></td>
                </tr>

                <tr>
                    <th>Stok</th>
                    <td><?php echo $data['stok']; ?></td>
                </tr>

            </table>

            <h5>Deskripsi Buku</h5>

            <p>
                <?php echo $data['deskripsi']; ?>
            </p>

            <a href="index.php"
            class="btn btn-secondary">

                Kembali ke Halaman Utama

            </a>

        </div>

    </div>

</div>

</body>
</html>