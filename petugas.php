<?php
include "header.php";
include "sidebar.php";
include "koneksi.php";
?>

<style>
  .content-wrapper {
    background: linear-gradient(135deg, #f8f9fa, #eef2f7);
    min-height: 100vh;
    padding: 20px;
  }
  .content-header h3 {
    font-weight: 800;
    color: #2c3e50;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-family: 'Poppins', sans-serif;
  }
  .btn-secondary {
    border-radius: 30px;
    padding: 8px 18px;
    font-weight: 600;
    font-size: 0.9rem;
    background: linear-gradient(135deg, #6c757d, #495057);
    border: none;
    color: #fff;
    box-shadow: 0 4px 12px rgba(108,117,125,0.3);
    transition: transform 0.2s ease, box-shadow 0.3s ease;
  }
  .btn-secondary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(108,117,125,0.5);
  }
  .card {
    border-radius: 15px;
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(6px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.08);
    overflow: hidden;
  }
  table.table {
    border-radius: 12px;
    overflow: hidden;
    margin: 0;
  }
  thead.table-dark {
    background: linear-gradient(135deg, #2c3e50, #34495e);
    color: #fff;
    font-size: 0.95rem;
    letter-spacing: 0.5px;
  }
  tbody tr {
    transition: all 0.2s ease;
  }
  tbody tr:hover {
    background: #f1f3f6;
    cursor: pointer;
    transform: scale(1.01);
  }
  tbody td, thead th {
    vertical-align: middle !important;
    font-family: 'Segoe UI', sans-serif;
    font-size: 0.9rem;
  }
  .btn-sm {
    border-radius: 12px;
    width: 34px;
    height: 34px;
    display: inline-flex;
    justify-content: center;
    align-items: center;
    font-size: 0.85rem;
  }
  .btn-warning {
    background: linear-gradient(135deg, #f39c12, #d35400);
    border: none;
    color: #fff;
    box-shadow: 0 4px 12px rgba(243,156,18,0.3);
  }
  .btn-warning:hover {
    box-shadow: 0 6px 18px rgba(243,156,18,0.5);
  }
  .btn-danger {
    background: linear-gradient(135deg, #e74c3c, #c0392b);
    border: none;
    color: #fff;
    box-shadow: 0 4px 12px rgba(231,76,60,0.3);
  }
  .btn-danger:hover {
    box-shadow: 0 6px 18px rgba(231,76,60,0.5);
  }
  .badge-level {
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  .badge-admin {
    background: #2ecc71;
    color: #fff;
    box-shadow: 0 3px 8px rgba(46,204,113,0.4);
  }
  .badge-staff {
    background: #3498db;
    color: #fff;
    box-shadow: 0 3px 8px rgba(52,152,219,0.4);
  }
</style>

<div class="content-wrapper">
  <div class="content-header d-flex justify-content-between align-items-center">
    <h3><i class="fa fa-user-tie text-secondary"></i> Data Petugas</h3>
    <a href="tambah_petugas.php" class="btn btn-secondary">
      <i class="fa fa-plus"></i> Tambah Petugas
    </a>
  </div>

  <div class="card">
    <div class="card-body p-0">
      <table class="table table-bordered table-striped mb-0">
        <thead class="table-dark">
          <tr>
            <th style="width: 8%;">ID</th>
            <th style="width: 25%;">Nama</th>
            <th style="width: 25%;">Username</th>
            <th style="width: 20%;">Level</th>
            <th style="width: 22%;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $query = mysqli_query($koneksi, "SELECT * FROM petugas ORDER BY id_petugas ASC");
          if(mysqli_num_rows($query) > 0){
            while($row = mysqli_fetch_assoc($query)){
              // Pastikan kolom level ada
              $level = isset($row['level']) ? $row['level'] : 'staff'; // default staff
              $badgeClass = ($level == 'admin') ? 'badge-admin' : 'badge-staff';
              $levelText = ($level == 'admin') ? 'Administrator' : 'Staff';
              ?>
              <tr>
                <td><?= $row['id_petugas']; ?></td>
                <td><?= htmlspecialchars($row['nama_petugas']); ?></td>
                <td><?= htmlspecialchars($row['username']); ?></td>
                <td><span class="badge-level <?= $badgeClass; ?>"><?= $levelText; ?></span></td>
                <td class="text-center">
                  <a href="edit_petugas.php?id=<?= $row['id_petugas']; ?>" class="btn btn-warning btn-sm" title="Edit"><i class="fa fa-edit"></i></a>
                  <a href="hapus_petugas.php?id=<?= $row['id_petugas']; ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Yakin hapus petugas ini?')"><i class="fa fa-trash"></i></a>
                </td>
              </tr>
          <?php }
          } else { ?>
            <tr>
              <td colspan="5" class="text-center text-muted">Belum ada data petugas</td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include "footer.php"; ?>
