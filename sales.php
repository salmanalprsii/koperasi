<?php include "header.php"; ?>
<?php include "sidebar.php"; ?>
<?php include "koneksi.php"; ?>

<div class="content-wrapper p-4">
  <div class="content-header d-flex justify-content-between align-items-center">
    <h3><i class="fa fa-cash-register text-success"></i> Data Sales</h3>
    <a href="sales_tambah.php" class="btn btn-success">
      <i class="fa fa-plus"></i> Tambah Sales
    </a>
  </div>

  <div class="card">
    <div class="card-body p-0">
      <table class="table table-bordered table-striped mb-0">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Nama Sales</th>
            <th>Tanggal</th>
            <th>Total</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $query = mysqli_query($koneksi, "SELECT * FROM sales ORDER BY id_sales DESC");
          while($row = mysqli_fetch_array($query)){ ?>
            <tr>
              <td><?= $row['id_sales']; ?></td>
              <td><?= $row['nama_sales']; ?></td>
              <td><?= $row['tgl_sales']; ?></td>
              <td>Rp <?= number_format($row['total'],0,',','.'); ?></td>
              <td class="text-center">
                <a href="sales_edit.php?id=<?= $row['id_sales']; ?>" class="btn btn-warning btn-sm"><i class="fa fa-edit"></i></a>
                <a href="sales_hapus.php?id=<?= $row['id_sales']; ?>" onclick="return confirm('Yakin hapus data?')" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></a>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include "footer.php"; ?>
