<?php include "header.php"; ?>
<?php include "sidebar.php"; ?>
<?php include "koneksi.php"; ?>

<div class="content-wrapper p-4">
  <div class="content-header d-flex justify-content-between align-items-center">
    <h3><i class="fa fa-receipt text-danger"></i> Data Transaksi</h3>
    <a href="transaction_tambah.php" class="btn btn-danger">
      <i class="fa fa-plus"></i> Tambah Transaksi
    </a>
  </div>

  <div class="card">
    <div class="card-body p-0">
      <table class="table table-bordered table-striped mb-0">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Tanggal</th>
            <th>Customer</th>
            <th>Sales</th>
            <th>Petugas</th>
            <th>Total</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $query = mysqli_query($koneksi, "
            SELECT t.id_transaksi, t.tanggal, t.total,
                   c.nama AS nama_customer, 
                   s.nama_sales, 
                   p.nama_petugas
            FROM transaksi t
            LEFT JOIN customer c ON t.id_customer = c.id_customer
            LEFT JOIN sales s ON t.id_sales = s.id_sales
            LEFT JOIN petugas p ON t.id_petugas = p.id_petugas
            ORDER BY t.id_transaksi DESC
          ");
          while($data = mysqli_fetch_array($query)){ ?>
            <tr>
              <td><?= $data['id_transaksi']; ?></td>
              <td><?= $data['tanggal']; ?></td>
              <td><?= $data['nama_customer']; ?></td>
              <td><?= $data['nama_sales']; ?></td>
              <td><?= $data['nama_petugas']; ?></td>
              <td>Rp <?= number_format($data['total'],0,',','.'); ?></td>
              <td class="text-center">
                <a href="transaction_edit.php?id=<?= $data['id_transaksi']; ?>" class="btn btn-info btn-sm"><i class="fa fa-edit"></i></a>
                <a href="transaction_hapus.php?id=<?= $data['id_transaksi']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')"><i class="fa fa-trash"></i></a>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include "footer.php"; ?>
