<?php include 'koneksi.php' ?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Website Donasi</title>
   <link rel="stylesheet" href="css/all.min.css">
   <link rel="stylesheet" href="css/bootstrap.min.css">
   <style>
      .hero {
         background: url('images/donate.jpg') center/cover no-repeat;
         min-height: 60vh;
         position: relative;
         display: flex;
         align-items: center;
         justify-content: center;
      }
      .hero::before {
         content: '';
         position: absolute;
         top: 0;
         left: 0;
         width: 100%;
         height: 100%;
         background: rgba(0, 0, 0, 0.5);
      }
      .hero-content {
         position: relative;
         z-index: 1;
      }
   </style>
</head>
<body class="d-flex flex-column vh-100 bg-light">
   <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow">
      <div class="container">
         <a href="index.php" class="navbar-brand fw-bold">UMS Peduli</a>
         <?php
         session_start();
         if ($_SESSION['is_login'] != true) { ?>
         <a href="login.php" class="btn btn-primary">Login</a>
         <?php } else { ?>
            <div>
               <a href="data_donasi.php" class="btn btn-primary">Dashboard</a>
               <a href="logout.php" class="btn btn-danger">Logout</a>
            </div>
         <?php } ?>
      </div>
   </nav>
   <div class="hero text-white text-center">
      <div class="hero-content">
         <h1 class="fw-bold">UMS Peduli</h1>
         <p class="fs-4">Yuk, bantu saudara kita wujudkan mimpinya</p>
      </div>
   </div>
   <div class="container mt-5">
      <div class="row text-center">
         <div class="col-md-4">
            <div class="card shadow p-3 bg-white">
            <?php
            $query = "SELECT SUM(nominal) AS total_donasi FROM donasi";
            $result = mysqli_query($conn, $query);
            $total_donasi = mysqli_fetch_array($result);
            ?>
               <h3 class="text-primary">Rp. <?= number_format($total_donasi['total_donasi'], 0, ',', '.') ?></h3>
               <p class="fw-bold">Dana Terkumpul</p>
            </div>
         </div>
         <div class="col-md-4">
            <div class="card shadow p-3 bg-white">
            <?php
               $query = "SELECT COUNT(*) AS total_donatur FROM donasi";
               $result = mysqli_query($conn, $query);
               $total_donatur = mysqli_fetch_array($result);
               ?>
               <h3 class="text-success"> <?= $total_donatur['total_donatur'] ?></h3>
               <p class="fw-bold">Total Donatur</p>
            </div>
         </div>
         <div class="col-md-4">
            <div class="card shadow p-3 bg-white">
            <?php
               $query = "SELECT tgl_diterima FROM donasi ORDER BY tgl_diterima DESC LIMIT 1";
               $result = mysqli_query($conn, $query);
               $tgl_diterima = mysqli_fetch_array($result);
               ?>
               <h3 class="text-danger"> <?= date('d-m-Y', strtotime($tgl_diterima['tgl_diterima'])) ?></h3>
               <p class="fw-bold">Tanggal Terakhir Donasi</p>
            </div>
         </div>
      </div>
   </div>
   <div class="container mt-5">
      <center><h1 class="py-3">Daftar Donasi</h1></center>
      <table class="table table-striped table-hover table-bordered">
         <thead class="table-dark text-center">
            <tr>
               <th>No</th>
               <th>Nama Donatur</th>
               <th>Nominal</th>
               <th>Metode Pembayaran</th>
               <th>Tanggal Diterima</th>
            </tr>
         </thead>
         <tbody>
            <?php
            $query = "SELECT * FROM donasi";
            $result = mysqli_query($conn, $query);
            $no = 0;
            while ($row = mysqli_fetch_array($result)) {
               $no++; ?>
            <tr class="text-center">
               <td><?= $no ?></td>
               <td><?= htmlspecialchars($row['nama']) ?></td>
               <td>Rp. <?= number_format($row['nominal'], 0, ',', '.') ?></td>
               <td><?= htmlspecialchars($row['metode']) ?></td>
               <td><?= date('d-m-Y', strtotime($row['tgl_diterima'])) ?></td>
            </tr>
            <?php } ?>
         </tbody>
      </table>
   </div>
   <script src="js/bootstrap.min.js"></script>
</body>
</html>