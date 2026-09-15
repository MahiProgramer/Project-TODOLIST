<div class="container-fluid wrap bg-warning" style="padding: 2%">
    <div class="row">
        <div align="center">
            <h1><strong>Aplikasi Todolist</strong></h1>
            <p>Selamat Datang, <?php echo $_SESSION['user']['nama']; ?></p>
        </div>
    </div>
    <div class="row">
    <div class="col-12 d-flex justify-content-end">
        <form action="logout.php" method="post">
            <button type="submit" class="btn btn-primary w-100">Logout</button>
        </form>
    </div>
</div>
<div class="mt-3 text-center">
    <!-- Konten tambahan bisa ditaruh di sini -->
</div>