<?php include "header.php"; ?>
<?php include "sidebar.php"; ?>
<?php include "koneksi.php"; ?>

<style>
/* (biarkan style dari versi kamu sebelumnya) */
</style>

<div class="content-wrapper">
  <div class="content-header d-flex justify-content-between align-items-center">
    <h3><i class="fa fa-users text-primary"></i> Data Customer</h3>
    <a href="customer_tambah.php" class="btn btn-primary">
      <i class="fa fa-plus"></i> Tambah Customer
    </a>
  </div>

  <div class="card">
    <div class="card-body p-0">
      <table class="table table-bordered table-striped mb-0">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Telepon</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $query = mysqli_query($koneksi, "SELECT * FROM customer ORDER BY id_customer DESC");
          while($data = mysqli_fetch_array($query)){ ?>
            <tr>
              <td><?= $data['id_customer']; ?></td>
              <td><?= $data['nama']; ?></td>
              <td><?= $data['alamat']; ?></td>
              <td><?= $data['telepon']; ?></td>
              <td class="text-center">
                <a href="customer_edit.php?id=<?= $data['id_customer']; ?>" class="btn btn-warning btn-sm"><i class="fa fa-edit"></i></a>
                <a href="customer_hapus.php?id=<?= $data['id_customer']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')"><i class="fa fa-trash"></i></a>

              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include "footer.php"; ?>
