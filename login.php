<?php
session_start();    
include "function.php";
?>  
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login ke Aplikasi Todolist</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <?php
    if (isset($_POST['username'])) {
        $username = $_POST['username'];
        $password = md5($_POST['password']);

        // Gunakan prepared statement
        $stmt = mysqli_prepare($con, "SELECT * FROM user WHERE username=? AND password=?");

        // Bind parameter harus dilakukan sebelum execute
        mysqli_stmt_bind_param($stmt, "ss", $username, $password);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        // Gunakan $result di sini, bukan $query
        if(mysqli_num_rows($result) > 0) {
            $data = mysqli_fetch_array($result);
            $_SESSION['user'] = $data;
            $_SESSION['id_user'] = $data['id_user'];
            echo '<script>alert("Selamat Datang, '.$data['nama'].'"); location.href="index.php";</script>';
        } else {
            echo '<script>alert("Username/Password tidak sesuai.");</script>';
        }
    }
    ?>

    <h3 class="text-center mb-4">Login User</h3>
    
    <form method="post" class="mx-auto" style="max-width: 400px;">
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Username</label>
            <input type="text" class="form-control" id="exampleInputEmail1" name="username" required>
            <div id="emailHelp" class="form-text">Masukkan Username Anda.</div>
        </div>
        <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">Password</label>
            <input type="password" class="form-control" id="exampleInputPassword1" name="password" required>
            <div id="emailHelp" class="form-text">Masukkan Password Anda.</div>
        </div>
        <button type="submit" class="btn btn-primary w-100">Login</button>
        <div class="mt-3 text-center">
            <a href="daftar.php" class="btn btn-link">Daftar</a>
        </div>
    </form>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
