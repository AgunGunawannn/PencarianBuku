<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Website Pencarian Buku</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
        }

        .hero{
            background: linear-gradient(to right, #0d6efd, #0056b3);
            color: white;
            padding: 100px 20px;
            text-align: center;
        }

        .hero h1{
            font-size: 55px;
            font-weight: bold;
        }

        .hero p{
            font-size: 20px;
            margin-top: 15px;
        }

        .fitur{
            padding: 60px 20px;
        }

        .card{
            border: none;
            border-radius: 15px;
            transition: 0.3s;
        }

        .card:hover{
            transform: translateY(-5px);
        }

        .footer{
            background: #0d6efd;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
        }

    </style>

</head>
<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">

    <div class="container">

        <a class="navbar-brand fw-bold" href="landing.php">
            Website Buku
        </a>

        <button class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">

                    <a class="nav-link active" href="landing.php">
                        Home
                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link" href="index.php">
                        Pencarian Buku
                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link" href="tambah.php">
                        Tambah Buku
                    </a>

                </li>

            </ul>

        </div>

    </div>

</nav>

<!-- HERO -->

<section class="hero">

    <div class="container">

        <h1>Website Pencarian Buku</h1>

        <p>
            Cari, lihat detail, dan tambah buku dengan mudah
        </p>

        <div class="mt-4">

            <a href="index.php"
            class="btn btn-light btn-lg me-2">

                Cari Buku

            </a>

            <a href="tambah.php"
            class="btn btn-warning btn-lg">

                Tambah Buku

            </a>

        </div>

    </div>

</section>

<!-- FITUR -->

<section class="fitur">

    <div class="container">

        <div class="row text-center">

            <!-- FITUR PENCARIAN -->

            <div class="col-md-4 mb-4">

                <div class="card shadow p-4">

                    <h3>📚 Pencarian Buku</h3>

                    <p>
                        Pengguna dapat mencari buku berdasarkan judul maupun penulis.
                    </p>

                    <a href="index.php"
                    class="btn btn-primary">

                        Cari Buku

                    </a>

                </div>

            </div>

            <!-- FITUR TAMBAH -->

            <div class="col-md-4 mb-4">

                <div class="card shadow p-4">

                    <h3>➕ Tambah Buku</h3>

                    <p>
                        Admin dapat menambahkan data buku lengkap beserta cover.
                    </p>

                    <a href="tambah.php"
                    class="btn btn-success">

                        Tambah Buku

                    </a>

                </div>

            </div>

            <!-- FITUR DETAIL -->

            <div class="col-md-4 mb-4">

                <div class="card shadow p-4">

                    <h3>📖 Detail Buku</h3>

                    <p>
                        Menampilkan informasi lengkap mengenai buku yang dipilih.
                    </p>

                    <a href="index.php"
                    class="btn btn-dark">

                        Lihat Detail

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- TENTANG -->

<section class="container mt-5">

    <div class="row align-items-center">

        <div class="col-md-6">

            <img
            src="https://images.unsplash.com/photo-1512820790803-83ca734da794"
            class="img-fluid rounded shadow">

        </div>

        <div class="col-md-6">

            <h2>Tentang Website</h2>

            <p>
                Website pencarian buku merupakan aplikasi berbasis web yang digunakan untuk membantu pengguna mencari dan mengelola data buku.
            </p>

            <p>
                Sistem dibuat menggunakan PHP, MySQL, Bootstrap, dan XAMPP.
            </p>

            <a href="index.php"
            class="btn btn-primary">

                Mulai Sekarang

            </a>

        </div>

    </div>

</section>

<!-- FOOTER -->

<div class="footer">

    <p>
        © 2026 Website Pencarian Buku | Projek RPL
    </p>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>