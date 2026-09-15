<div class="card border-1 border-warning shadow-lg">
    <div class="card-body">
        <h4 class="text-center">Todolist</h4>
        <ul class="list-group">
            <?php
                $id_user = intval($_SESSION['id_user']); // Ambil id user dari session
                $sql = "SELECT * FROM todolist WHERE id_user = $id_user ORDER BY tanggal DESC";
                $result = $con->query($sql);
                while($data = $result->fetch_array()) { ?>
                <li class="list-group-item border-bottom border-warning">
                    <div class="row justify-content-between">
                        <div class="col-md-9 text-start">
                            <?php if($data ['status'] === 'selesai') { ?>
                                <span class="fw-bold position-relative"><?= $data['taskname'] ?>
                                    <i class="position-absolute top-0 start-100 badge bg-success fa-solid fa-check" 
                                        style="margin-left: 10px;"> </i><br>
                                </span>
                            <?php } else { ?>
                                <span class="fw-bold position-relative"><?= $data['taskname'] ?>
                                    <i class="position-absolute top-0 start-100 badge bg-danger fa-solid fa-xmark" 
                                        style="margin-left: 10px;"> </i><br>
                                </span>
                            <?php } ?>
                            <span class="fw-normal span-date badge bg-primary">Date: <?= $data['tanggal'] ?></span> |
                            <?php if($data['prioritas'] === 'tinggi') { ?>
                                <span class="text-capitalize fw-normal span-date badge bg-danger"><?= $data['prioritas'] ?></span>
                            <?php } else if($data['prioritas'] === 'sedang') { ?>
                                <span class="text-capitalize fw-normal span-date badge bg-warning"><?= $data['prioritas'] ?></span> 
                            <?php } else if($data['prioritas'] === 'rendah') { ?>
                                <span class="text-capitalize fw-normal span-date badge bg-success"><?= $data['prioritas'] ?></span>
                            <?php } ?>
                        </div>
                        <div class="col-md-3 text-end">
                            <button class="btn btn-sm btn-success add-subtask" data-task-id="<?= $task['id'] ?>">
                                <i class="bi bi-plus"></i> Subtask
                            </button>
                            <a class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEditTodo<?= $data['id'];
                                ?>"><i class="fa-regular fa-pen-to-square"> </i></a>
                            <a href="fungsiCRUD.php?hapus=<?= $data['id'] ?>" onclick="return confirm('Apakah Anda Yakin?')" 
                                class="btn btn-sm btn-danger"><i class="fa-solid fa-trash"> </i></a>
                            </div>
                    </div>
                    <?php include "formEditTodo.php" ?>
                </li>

            <?php } ?>
        </ul>
    </div>
</div>