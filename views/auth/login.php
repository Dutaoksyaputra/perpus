<?php 
    $ps="";

    if (isset($_POST['login'])) {
          $username=$_POST['username'];
          $password=$_POST['password'];

        if($username=="atud" && $password=="235"){
          setcookie('login', 'oke', time() + 3600, "/");

          header("Location:./");
        }else{
            $ps="
            <div class='text-danger bg-danger-subtle px-4 py-3 rounded'>
              username dan pasword salah
              </div>
            ";
        }

        }

 ?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login E-Library - SMK Pasundan Subang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="
    stylesheet">

    <style>

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #e3f2fd; /* Biru sangat muda untuk background luar */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .login-container {
            width: 900px;
            max-width: 95%;
            display: flex;
            overflow: hidden;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 50, 100, 0.15);
        }

        /* Bagian Kiri (Biru Tua) */
        .brand-section {
            background-color: #0d47a1; /* Biru Navy */
            color: white;
            padding: 40px;
            width: 40%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .brand-section h2 {
            font-weight: 600;
            letter-spacing: 2px;
            margin-bottom: 5px;
        }

        .brand-section p {
            font-size: 0.8rem;
            opacity: 0.8;
            line-height: 1.5;
        }

        /* Bagian Kanan (Biru Muda) */
        .login-section {
            background-color: #f0f7ff; /* Biru langit sangat muda */
            padding: 60px 50px;
            width: 60%;
            position: relative;
        }

        .login-section h3 {
            color: #0d47a1;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .login-section .sub-text {
            font-size: 0.85rem;
            color: #546e7a;
            margin-bottom: 30px;
        }

        .form-label {
            color: #0d47a1;
            font-weight: 500;
            margin-bottom: 5px;
        }

        .form-control {
            background-color: #ffffff;
            border: 1px solid #bbdefb;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 20px;
        }

        .form-control:focus {
            border-color: #0d47a1;
            box-shadow: 0 0 0 0.25rem rgba(13, 71, 161, 0.1);
        }

        .btn-masuk {
            background-color: #0d47a1;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            width: 100%;
            font-weight: 600;
            margin-top: 10px;
            transition: 0.3s;
        }

        .btn-masuk:hover {
            background-color: #1565c0;
            color: #fff;
            transform: translateY(-2px);
        }

        .footer-text {
            font-size: 0.75rem;
            color: #90a4ae;
            text-align: center;
            margin-top: 30px;
        }

        .forgot-password {
            text-decoration: none;
            color: #1976d2;
            font-weight: 600;
            font-size: 0.85rem;
            float: right;
        }

        /* Responsive Mobile */
        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
            }
            .brand-section, .login-section {
                width: 100%;
                padding: 30px;
            }
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="brand-section">
         <img src="img/logo.png" style="height: 100px;">

        <hr style="width: 70px; border: 2px solid white; opacity: 1; margin: 20px 0;">
        <h4>E-Library</h4>

        <p>Sistem Informasi Perpustakaan Digital<br>SMK Pasundan Subang</p>
    </div>

    <div class="login-section">
        <h3>Selamat Datang</h3>
        <p class="sub-text">Masukkan kredensial akun Anda untuk melanjutkan.</p>

        <div class="text-danger bg-danger-subtle px-4 py-3 rounded">
          <?= $ps ?>
        </div>
    
        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Masukkan Username">
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="********">
            </div>

            <div class="row mb-3">
                <div class="col-6">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="remember">
                        <label class="form-check-label small text-muted" for="remember">Ingat saya</label>
                    </div>
                </div>
                <div class="col-6">
                    <a href="#" class="forgot-password">Lupa Password?</a>
                </div>
            </div>

            <button type="submit" class="btn btn-masuk shadow-sm" name="login">Masuk Sekarang</button>
        </form>

        <div class="footer-text">
            © 2026 SMK Pasundan Subang
        </div>
    </div>
</div>

</body>
</html>