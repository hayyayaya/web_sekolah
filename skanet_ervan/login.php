<?php
include "koneksi.php";

if(isset($_POST['login'])){
    $usn = $_POST['usn'];
    $pass = $_POST['pass'];

    $query = mysqli_query($koneksi,"SELECT * FROM users WHERE usn='$usn' AND pass='$pass'");
    $cek = mysqli_num_rows($query);

    if($cek > 0){
        session_start();
        $_SESSION['status'] = "sukses";
        $_SESSION['usn'] = $usn;
        $_SESSION['pass'] = $pass;

        header('location:halaman/');
        exit;
    }else{
        echo "<script>alert('Username atau Password salah!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SMKN Takeran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        body{
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            background:linear-gradient(135deg,#e7f0ff,#f5f8ff);
            font-family:Arial,sans-serif;
        }
        .login{
            width:100%;
            max-width:410px;
            padding:15px;
        }
        .login-card{
            background:white;
            border:0;
            border-radius:18px;
            box-shadow:0 10px 35px rgba(13,110,253,.10);
        }
        .login-icon{
            width:65px;
            height:65px;
            display:flex;
            align-items:center;
            justify-content:center;
            margin:0 auto 18px;
            border-radius:18px;
            background:#e7f0ff;
            color:#0d6efd;
            font-size:30px;
        }
        .form-control{
            padding:12px 14px;
            border-radius:9px;
            border:1px solid #dce5f2;
        }
        .input-group-text{
            border-color:#dce5f2;
            color:#0d6efd;
        }
        .form-control:focus{
            border-color:#0d6efd;
            box-shadow:0 0 0 3px rgba(13,110,253,.12);
        }
        .btn-login{
            background:#0d6efd;
            color:white;
            padding:12px;
            border:0;
            border-radius:9px;
            font-weight:600;
        }
        .btn-login:hover{
            background:#0b5ed7;
            color:white;
        }
        .kembali{
            display:block;
            text-align:center;
            margin-top:18px;
            color:#0d6efd;
            text-decoration:none;
            font-size:14px;
        }
        .kembali:hover{
            color:#0a58ca;
        }
        .judul{
            color:#174ea6;
        }
    </style>
</head>
<body>

<div class="login">
    <div class="card login-card">
        <div class="card-body p-4 p-md-5">
            <div class="login-icon">
                <i class="bi bi-mortarboard-fill"></i>
            </div>

            <h3 class="text-center fw-bold mb-2 judul">SMKN Takeran</h3>

            <form action="" method="post">
                <label class="form-label fw-semibold">Username</label>
                <div class="input-group mb-3">
                    <input type="text" name="usn" class="form-control" placeholder="Masukkan username" required autocomplete="off">
                </div>

                <label class="form-label fw-semibold">Password</label>
                <div class="input-group mb-4">
                    <input type="password" name="pass" class="form-control" placeholder="Masukkan password" required autocomplete="off">
                </div>

                <button type="submit" name="login" class="btn btn-login w-100">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Login
                </button>

                <a href="index.php" class="kembali">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </form>
        </div>
    </div>
</div>
</body>
</html>