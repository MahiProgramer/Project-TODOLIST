<?php
// Pastikan session sudah dimulai
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Pastikan id_user ada di session
if (!isset($_SESSION['id_user'])) {
    echo "Anda harus login terlebih dahulu.";
    exit();
}

$id_user = intval($_SESSION['id_user']);  // Ambil id_user dari session

// Query untuk mengambil todolist yang belum selesai berdasarkan id_user
$sql = "SELECT * FROM todolist WHERE id_user = $id_user AND status = 'belum selesai' ORDER BY tanggal DESC";
$result = $con->query($sql);
?>

<div class="card border-1 border-danger shadow-lg">
    <div class="card-body">
        <h4 class="text-center">Todolist Belum Selesai</h4>
        <ul class="list-group">
            <?php
            if ($result->num_rows > 0) {
                // Jika ada data
                while ($data = $result->fetch_array()) { ?>
                    <li class="list-group-item border-bottom border-danger">
                        <?= $data['taskname'] ?>
                    </li>
                <?php }
            } else {
                // Jika tidak ada task yang ditemukan
                echo "<li class='list-group-item'>Kosong.</li>";
            }
            ?>
        </ul>
    </div>
</div>
