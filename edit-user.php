<?php 
include_once('function.php');
include_once('templates/header.php');

// jika ada id_user di URL
if (isset($_GET['id'])) {
    $id_user = $_GET['id'];
    // ambil data user yang sesuai dengan id_user
    $data = query("SELECT * FROM users WHERE id_user = '$id_user'")[0];
}
?>

<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Ubah Data user</h1>

    <?php 
    // jika ada tombol simpan
    if (isset($_POST['simpan'])) {
        if (ubah_user($_POST) > 0) {
    ?>      
            <div class="alert alert-success" role="alert">
                Data Berhasil diubah!
            </div>
        <?php
        } else {
        ?>
            <div class="alert alert-danger" role="alert">
                Data gagal diubah!
            </div>
    <?php
        }
    } 

    ?>

    <!-- Konten Edit Data user -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6>Data user</h6>
        </div>
        <div class="card-body">
            <form method="post" action="">
        <div class="modal-body">
            <input type="hidden" name="id_user" id="id_user" required value="<?= $id_user ?>">
            <div class="form-group row">
                <label for="username" class="col-sm-3 col-form-label">Username</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="username" id="username" required value="<?= $data['username'] ?>">
                </div>
            </div>
            <div class="form-group row">
                <label for="user_role" class="col-sm-3 col-form-label">User Role</label>
                <div class="col-sm-8">
                   <select class="form-control" name="user_role" id="user_role">
                        <option value="admin" <?= $data['user_role'] = 'admin' ? 'selected' : ''; ?>>Administrator</option>
                        <option value="operator" <?= $data['user_role'] = 'operator' ? 'selected' : ''; ?>>Operator</option>
                   </select>
                </div>
            </div>            
        <div class="form-group row">
            <label for="" class="col-sm-3 col-form-label"></label>
            <div class="col-sm-8 d-flex jusify-content-end">
                <div>
                    <a type="button" class="btn btn-danger btn-icon-split" href="users.php">
                        <span class="icon text-while-50">
                            <i class="fas fa-chevron-left"></i>
                        </span>
                        <span class="text">Kembali</span>
                    </a>
                    <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </div>
      </form>
        </div>
    </div>

</div>
<!-- /.container-fluid -->
</div>

<?php 
include_once('templates/footer.php');
?>