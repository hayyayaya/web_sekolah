<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMKN Takeran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        body{
            background:#f4f4f4;
            color:#333;
        }
        .banner{
            width:100%;
            height:400px;
            object-fit:cover;
        }
        .artikel{
            background:white;
            padding:30px;
            border-radius:10px;
        }
        .artikel h1{
            font-weight:700;
        }
        .artikel p{
            font-size:16px;
            line-height:1.8;
            text-align:justify;
        }
        .info{
            background:white;
            padding:25px;
            border-radius:10px;
        }
        .info-item{
            display:flex;
            gap:12px;
            margin-bottom:18px;
        }
        .info-item i{
            font-size:20px;
            color:#198754;
        }
        .judul{
            font-weight:700;
            margin-bottom:20px;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
    <div class="container">

        <a class="navbar-brand fw-bold" href="../halaman/">
            <i class="bi bi-mortarboard-fill"></i> SMKN Takeran
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link text-warning" href="login.php">
                        <i class="bi bi-box-arrow-in-right"></i> Login
                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>
<img src="skanet.jpg" class="img-fluid banner" alt="SMKN Takeran">

<div class="container my-5">
    <div class="row g-4">
        <div class="col-lg-8">
            <article class="artikel shadow-sm">
                <h1>SMKN Takeran, Sekolah Kejuruan untuk Membangun Generasi Masa Depan</h1>
                <div class="text-secondary small mb-4">
                    <i class="bi bi-journal-text"></i> Artikel Pendidikan
                </div>

                <p>SMKN Takeran merupakan salah satu sekolah menengah kejuruan yang berada di Kecamatan Takeran, Kabupaten Magetan, Jawa Timur. Sebagai lembaga pendidikan kejuruan, SMKN Takeran menjadi tempat bagi para siswa untuk menuntut ilmu, mengembangkan potensi diri, serta mempersiapkan keterampilan untuk menghadapi masa depan.</p>

                <p>Dalam proses pembelajarannya, siswa tidak hanya mendapatkan materi secara teori, tetapi juga melakukan berbagai kegiatan praktik sesuai bidang keahlian masing-masing. Melalui pembelajaran tersebut, siswa dilatih agar mampu memahami materi dan menerapkannya dalam kehidupan nyata.</p>

                <p>Selain kegiatan akademik, lingkungan sekolah juga menjadi tempat bagi siswa untuk mengembangkan kreativitas, kedisiplinan, tanggung jawab, dan kerja sama. Berbagai kegiatan sekolah dapat menjadi pengalaman berharga dalam membentuk karakter serta meningkatkan kemampuan siswa.</p>

                <p>Di era perkembangan teknologi yang semakin pesat, pendidikan kejuruan memiliki peran penting dalam mempersiapkan generasi muda yang mampu beradaptasi dengan perubahan zaman. Oleh karena itu, SMKN Takeran diharapkan dapat terus menjadi tempat lahirnya generasi yang terampil, berpengetahuan, kreatif, dan siap menghadapi berbagai tantangan di masa depan.</p>
            </article>
        </div>

        <div class="col-lg-4">
            <div class="info shadow-sm mb-4">
                <h4 class="judul">Mengenal SMKN Takeran</h4>
                <p>SMKN Takeran adalah sekolah menengah kejuruan yang berlokasi di Kecamatan Takeran, Kabupaten Magetan, Jawa Timur. Sekolah ini menjadi tempat bagi siswa untuk mengembangkan ilmu pengetahuan dan keterampilan sesuai bidang keahlian.</p>
            </div>

            <div class="info shadow-sm">
                <h4 class="judul">Informasi Tempat</h4>
                <div class="info-item">
                    <i class="bi bi-geo-alt-fill"></i>
                    <div>
                        <strong>Lokasi</strong>
                        <p class="mb-0">Kecamatan Takeran, Kabupaten Magetan, Jawa Timur</p>
                    </div>
                </div>
                <div class="info-item">
                    <i class="bi bi-building"></i>
                    <div>
                        <strong>Nama Sekolah</strong>
                        <p class="mb-0">SMKN Takeran</p>
                    </div>
                </div>
                <div class="info-item">
                    <i class="bi bi-mortarboard-fill"></i>
                    <div>
                        <strong>Jenis Pendidikan</strong>
                        <p class="mb-0">Sekolah Menengah Kejuruan</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>