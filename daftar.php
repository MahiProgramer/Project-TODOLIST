<?php
session_start();    
include "function.php";
?>  
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <?php
        if(isset($_POST['username'])) {
            $nama = $_POST['nama'];
            $username = $_POST['username'];
            $password = md5($_POST['password']);

            $query = mysqli_query($con, "INSERT INTO user(nama, username, password) VALUES 
                ('$nama', '$username', '$password')");
            if($query) {
                echo '<script>alert("Selamat, pendaftaran anda berhasil. Silakan login.");</script>';
            } else {
                echo '<script>alert("Pendaftaran gagal!");</script>';
            }
        }
    ?>

    <h3 class="text-center mb-3">Registrasi User</h3>

    <form method="post" class="mx-auto" style="max-width: 500px;">
        <div class="mb-1">
            <label for="inputNama" class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control" id="inputNama" name="nama" required>
        </div>
        <div class="mb-3">
            <label for="inputUsername" class="form-label">Username</label>
            <input type="text" class="form-control" id="inputUsername" name="username" required>
        </div>
        <div class="mb-3">
            <label for="inputPassword1" class="form-label">Password</label>
            <input type="password" class="form-control" id="inputPassword1" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Daftar User</button>
        <div class="mt-3 text-center">
            <a href="login.php" class="btn btn-link">Kembali ke Halaman Login</a>
        </div>
    </form>

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
