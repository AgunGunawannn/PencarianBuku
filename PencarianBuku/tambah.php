<?php
include 'koneksi.php';

if(isset($_POST['submit'])){

    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $penerbit = $_POST['penerbit'];
    $tahun = $_POST['tahun'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];
    $kategori = $_POST['kategori'];

    $cover = $_FILES['cover']['name'];
    $tmp = $_FILES['cover']['tmp_name'];

    move_uploaded_file($tmp, "cover/".$cover);

    mysqli_query($conn,
    "INSERT INTO buku VALUES(
    '',
    '$judul',
    '$penulis',
    '$penerbit',
    '$tahun',
    '$stok',
    '$cover',
    '$deskripsi',
    '$kategori'
    )");

    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Tambah Buku</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

    <h2>Tambah Buku</h2>

    <form method="POST" enctype="multipart/form-data">

        <div class="mb-3">
            <label>Judul Buku</label>
            <input type="text" name="judul" class="form-control">
        </div>

        <div class="mb-3">
            <label>Penulis</label>
            <input type="text" name="penulis" class="form-control">
        </div>

        <div class="mb-3">
            <label>Penerbit</label>
            <input type="text" name="penerbit" class="form-control">
        </div>

        <div class="mb-3">
            <label>Tahun Terbit</label>
            <input type="number" name="tahun" class="form-control">
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control">
        </div>

        <div class="mb-3">
            <label>Kategori</label>

            <select name="kategori" class="form-control">

                <?php

                $kategori = mysqli_query($conn,"SELECT * FROM kategori");

                while($k = mysqli_fetch_array($kategori)){

                ?>

                <option value="<?php echo $k['id_kategori']; ?>">
                    <?php echo $k['nama_kategori']; ?>
                </option>

                <?php } ?>

            </select>

        </div>

        <div class="mb-3">
            <label>Cover Buku</label>
            <input type="file" name="cover" class="form-control">
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control"></textarea>
        </div>

        <button type="submit"
        name="submit"
        class="btn btn-primary">

            Simpan Buku

        </button>

        <a href="index.php"
        class="btn btn-secondary">

            Kembali

        </a>

    </form>

</div>

</body>
</html>