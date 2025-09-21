<?php include "header.php"; ?>
<?php include "sidebar.php"; ?>

<style>
  .content-wrapper {
    background: linear-gradient(135deg, #e0f7fa, #fce4ec);
    min-height: 100vh;
    padding: 20px;
  }
  .content-header h1 {
    font-weight: 900;
    color: #2d3436;
    margin-bottom: 30px;
    font-family: 'Poppins', sans-serif;
    text-shadow: 2px 2px 6px rgba(0,0,0,0.1);
  }

  .dashboard-box {
    border-radius: 20px;
    background: rgba(255, 255, 255, 0.7);
    backdrop-filter: blur(12px);
    padding: 30px 20px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    text-align: center;
    position: relative;
    overflow: hidden;
  }
  .dashboard-box:hover {
    transform: translateY(-8px) scale(1.03);
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
  }

  .dashboard-box h3 {
    font-size: 2.6rem;
    font-weight: 800;
    color: #2d3436;
    margin-bottom: 8px;
  }
  .dashboard-box p {
    font-size: 1.1rem;
    font-weight: 600;
    text-transform: uppercase;
    color: #636e72;
    letter-spacing: 1px;
  }

  .dashboard-icon {
    font-size: 4rem;
    margin-bottom: 15px;
    color: #0984e3;
    opacity: 0.8;
    transition: transform 0.3s ease;
  }
  .dashboard-box:hover .dashboard-icon {
    transform: rotate(8deg) scale(1.1);
    opacity: 1;
  }

  .dashboard-link {
    display: inline-block;
    margin-top: 15px;
    padding: 10px 20px;
    border-radius: 25px;
    background: #0984e3;
    color: #fff;
    font-weight: 600;
    font-size: 0.9rem;
    text-decoration: none;
    letter-spacing: 0.5px;
    transition: background 0.3s ease, transform 0.2s ease;
  }
  .dashboard-link:hover {
    background: #0652DD;
    transform: scale(1.05);
  }

  /* Custom gradient colors for each box */
  .info { background: linear-gradient(135deg, #74b9ff, #a29bfe); }
  .success { background: linear-gradient(135deg, #55efc4, #00b894); }
  .warning { background: linear-gradient(135deg, #ffeaa7, #fab1a0); }
  .danger { background: linear-gradient(135deg, #ff7675, #d63031); }
</style>

<div class="content-wrapper">
  <div class="content-header">
    <h1>📊 Dashboard</h1>
  </div>

  <div class="row">
    <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
      <div class="dashboard-box info">
        <div class="dashboard-icon"><i class="fas fa-users"></i></div>
        <h3>150</h3>
        <p>Customer</p>
        <a href="customer.php" class="dashboard-link">Detail <i class="fas fa-arrow-circle-right"></i></a>
      </div>
    </div>

    <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
      <div class="dashboard-box success">
        <div class="dashboard-icon"><i class="fas fa-cash-register"></i></div>
        <h3>Rp 12jt</h3>
        <p>Total Sales</p>
        <a href="sales.php" class="dashboard-link">Detail <i class="fas fa-arrow-circle-right"></i></a>
      </div>
    </div>

    <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
      <div class="dashboard-box warning">
        <div class="dashboard-icon"><i class="fas fa-box"></i></div>
        <h3>320</h3>
        <p>Item</p>
        <a href="item.php" class="dashboard-link">Detail <i class="fas fa-arrow-circle-right"></i></a>
      </div>
    </div>

    <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
      <div class="dashboard-box danger">
        <div class="dashboard-icon"><i class="fas fa-receipt"></i></div>
        <h3>75</h3>
        <p>Transaksi</p>
        <a href="transaksi.php" class="dashboard-link">Detail <i class="fas fa-arrow-circle-right"></i></a>
      </div>
    </div>
  </div>
</div>

<?php include "footer.php"; ?>
