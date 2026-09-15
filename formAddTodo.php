<!-- Modal -->
<div class="modal fade" id="modalAddTodo" tabindex="-1" aria-labelledby="modalAddTodoLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="modalAddTodoLabel">Tambah Todo</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="" method="POST">
          <div class="form-group">
            <input type="text" class="form-control mb-2" name="taskname" placeholder="Masukkan nama todo" 
            required>
            <select class="form-select mb-2" name="status" required>
                <option selected disabled>Pilih Status</option>
                <option value="selesai">Selesai</option>    
                <option value="belum selesai">Belum Selesai</option>
            </select>
            <select class="form-select mb-2" name="prioritas" required>
                <option selected disabled>Pilih Prioritas</option>
                <option value="tinggi">Tinggi</option>    
                <option value="sedang">Sedang</option>    
                <option value="rendah">Rendah</option>
            </select>
            <input type="text" onfocus="(this.type='date')" onblur="(this.type='text')" name="tanggal" 
                class="form-control mb-2" placeholder="Masukkan Tanggal" required>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
            <button type="submit" name="tambahTodo" class="btn btn-primary">Tambah Todo</button>
          </div>
<?php
if (isset($_POST['tambahTodo'])) {
    include "function.php";
    $taskname = $_POST['taskname'];
    $status = $_POST['status'];
    $prioritas = $_POST['prioritas'];
    $tanggal = $_POST['tanggal'];
    $id_user = $_SESSION['id_user'];

    $query = mysqli_query($con, "INSERT INTO todolist (taskname, status, prioritas, tanggal, id_user)
                                 VALUES ('$taskname', '$status', '$prioritas', '$tanggal', '$id_user')");

    if ($query) {
        echo '<script>alert("Todo berhasil ditambahkan!"); location.href="index.php";</script>';
    } else {
        echo '<script>alert("Gagal menambahkan todo.");</script>';
    }
  }
    ?> 

        </form>
      </div>
    </div>
  </div>
</div>