<?php
include "function.php";
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit();
}
$id_user = $_SESSION['id_user'];

// Fungsi tambah todolist
if (isset($_POST["tambahTodo"])) {
    $taskname = $con->real_escape_string($_POST['taskname']);
    $status = $con->real_escape_string($_POST['status']);
    $prioritas = $con->real_escape_string($_POST['prioritas']);
    $tanggal = $con->real_escape_string($_POST['tanggal']);

    $sql = "INSERT INTO todolist (taskname, status, prioritas, tanggal, id_user) 
            VALUES ('$taskname', '$status', '$prioritas', '$tanggal', '$id_user')";
    $query = $con->query($sql);

    if ($query === true) {
        header("Location: index.php");
        exit();
    } else {
        echo "<script>alert('Tambah Todolist Gagal');</script>";
    }
}

// Fungsi edit todo
if (isset($_POST["id"])) {
    $id = $con->real_escape_string($_POST['id']);
    $taskname = $con->real_escape_string($_POST['taskname']);
    $status = $con->real_escape_string($_POST['status']);
    $prioritas = $con->real_escape_string($_POST['prioritas']);
    $tanggal = $con->real_escape_string($_POST['tanggal']);

    // Edit hanya jika milik user ini
    $sql = "UPDATE todolist SET taskname='$taskname', status='$status', 
            prioritas='$prioritas', tanggal='$tanggal' 
            WHERE id='$id' AND id_user='$id_user'";
    $query = $con->query($sql);

    if ($query === true) {
        header("Location: index.php");
        exit();
    } else {
        echo "<script>alert('Edit Todolist Gagal');</script>";
    }
}

// Fungsi hapus todolist
if (isset($_GET['hapus'])) {
    $id = $con->real_escape_string($_GET['hapus']);
    $sql = "DELETE FROM todolist WHERE id='$id' AND id_user='$id_user'";
    $query = $con->query($sql);

    header("Location: index.php");
    exit();
}
// Fungsi 
?>
