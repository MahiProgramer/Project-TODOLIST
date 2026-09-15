<?php
$con = new mysqli("127.0.0.1", "root", "", "todolist_nyar", 3307);

if ($con->connect_error) {
    die("Koneksi gagal: " . $con->connect_error);
}
?>
