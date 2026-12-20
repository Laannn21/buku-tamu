<?php 
require_once('function.php');
include_once('templates/header.php');
// pengecekan user role bukan admin maka tidak boleh mengakses halaman
if (($_SESSION['role'])!=='admin'){
    echo"<script>alert('anda tidak memiliki akses')</script>";
    echo"<script>window.location.href='index.php'</script>";
}
?>

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <h1 class="h3 mb-4 text-gray-800">Data User</h1>

                    <?php 
                    // jika ada tombol simpan
                    if (isset($_POST['simpan'])) {
                        if (tambah_user($_POST) > 0) {
                    ?>      
                            <div class="alert alert-success" role="alert">
                                Data berhasil disimpan!
                            </div>  
                        <?php
                        } else {
                        ?>
                            <div class="alert alert-danger" role="alert">
                                Data gagal disimpan!
                            </div>
                    <?php       
                        }
                    } else if (isset($_POST['ganti_password'])) {
                        if (ganti_password($_POST) > 0) {
                        ?>
                            <div class="alert alert-success" role="alert">
                                Password berhasil diubah!
                            </div>
                        <?php
                        } else {
                        ?>
                            <div class="alert alert-danger" role="alert">
                                Password gagal diubah!
                            </div>
                    <?php
                        }
                    }
                    ?>

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <button type="button" class="btn btn-primary btn-icon-split"
                            data-toggle="modal" data-target="#tambahModal">
                                <span class="icon text-white-50">
                                    <i class="fas fa-plus"></i>
                                </span>
                                <span class="text">Data User</span>
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Username</th>
                                            <th>User Role</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>No</th>
                                            <th>Username</th>
                                            <th>User Role</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                        <?php 
                                        // penomoran auto-increment
                                        $no = 1;
                                        // query untuk memanggil semua data dari tabel users
                                        $users = query("SELECT * FROM users");
                                        foreach($users as $user) : ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><?= $user['username'] ?></td>
                                            <td><?= $user['user_role'] ?></td>
                                            <td>
                                                <a class="btn btn-success" href="edit-user.php?id=<?= $user['id_user'] ?>">Ubah</a>
                                                <a onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')" class="btn btn-danger" 
                                                href="hapus-user.php?id=<?= $user['id_user'] ?>">Hapus</a>
                                                <button type="button" class="btn btn-info btn-icon-split" data-toggle="modal"
                                                data-target="#gantiPassword" data-id="<?= $user['id_user'] ?>">
                                                    <span class="text">Ganti Password</span>
                                                </button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>

<?php 
    // mengambil data user dari tabel dengan kode terbesar
    $query = mysqli_query($koneksi, "SELECT max(id_user) as kodeTerbesar FROM users");
    $data = mysqli_fetch_array($query);
    $kodeuser = $data['kodeTerbesar'];

    // mengambil angka dari kode terbesar, dimulakan dari indeks ke-3 (setelah 'usr')
    $urutan = (int) substr($kodeuser, 3, 2);

    // nomor yang diambil akan ditambah 1 untuk menentukan nomor urut berikutnya
    $urutan++;

    // membuat kode user baru (usr01, usr02, dst.)
    $huruf = "usr";
    $kodeuser = $huruf . sprintf("%02s", $urutan);
?>

<!-- Modal Tambah -->
<div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="tambahModalLabel">Tambah Data User</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form method="post" action="">
        <div class="modal-body">
            <input type="hidden" name="id_user" id="id_user" required value="<?= $kodeuser ?>">
            <div class="form-group row">
                <label for="username" class="col-sm-3 col-form-label">Username</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="username" required id="username">
                </div>
            </div>           
            <div class="form-group row">
                <label for="password" class="col-sm-3 col-form-label">Password</label>
                <div class="col-sm-8">
                    <input type="password" class="form-control" name="password" required id="password">
                </div>
            </div>           
            <div class="form-group row">
                <label for="user_role" class="col-sm-3 col-form-label">User Role</label>
                <div class="col-sm-8">
                    <select class="form-control" name="user_role" id="user_role">
                        <option value="admin">Administrator</option>
                        <option value="operator">Operator</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Keluar</button>
            <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Ganti Password -->
<div class="modal fade" id="gantiPassword" tabindex="-1" aria-labelledby="gantiPasswordLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="gantiPasswordLabel">Ganti Password</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="post" action="">
                <div class="modal-body">
                    <input type="hidden" name="id_user" required id="id_user">
                    <div class="form-group row">
                        <label for="password" class="col-sm-4 col-form-label">Password Baru</label>
                        <div class="col-sm-7">
                            <input type="password" class="form-control" required name="password" id="password">
                        </div>
                    </div>
                </div> 
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Keluar</button>
                    <button type="submit" class="btn btn-primary" name="ganti_password">Simpan</button>
                </div>       
            </form>
        </div>
    </div>
</div>
<?php
include_once('templates/footer.php');
?>