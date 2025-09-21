<?php include "header.php"; ?>
<?php include "sidebar.php"; ?>
<?php include "koneksi.php"; ?>

<div class="content-wrapper p-4">
  <div class="content-header d-flex justify-content-between align-items-center">
    <h3><i class="fa fa-box text-warning"></i> Data Item</h3>
    <a href="tambah_item.php" class="btn btn-warning">
      <i class="fa fa-plus"></i> Tambah Item
    </a>
  </div>

  <div class="card">
    <div class="card-body p-0">
      <table class="table table-bordered table-striped mb-0">
        <thead class="table-dark">
          <tr>
            <th style="width: 8%;">ID</th>
            <th style="width: 25%;">Nama Item</th>
            <th style="width: 15%;">UOM</th>
            <th style="width: 15%;">Harga Beli</th>
            <th style="width: 15%;">Harga Jual</th>
            <th style="width: 22%;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $query = mysqli_query($koneksi, "SELECT * FROM item ORDER BY id_item DESC");
          if(mysqli_num_rows($query) > 0){
            while($row = mysqli_fetch_assoc($query)){ ?>
              <tr>
                <td><?= $row['id_item']; ?></td>
                <td><?= $row['nama_item']; ?></td>
                <td><?= $row['uom']; ?></td>
                <td>Rp <?= number_format($row['harga_beli'],0,',','.'); ?></td>
                <td>Rp <?= number_format($row['harga_jual'],0,',','.'); ?></td>
                <td class="text-center">
                  <a href="edit_item.php?id=<?= $row['id_item']; ?>" class="btn btn-warning btn-sm" title="Edit"><i class="fa fa-edit"></i></a>
                  <a href="hapus_item.php?id=<?= $row['id_item']; ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Hapus item ini?')"><i class="fa fa-trash"></i></a>
                </td>
              </tr>
          <?php }
          } else {
            echo "<tr><td colspan='6' class='text-center text-muted'>Belum ada data item</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include "footer.php"; ?>
