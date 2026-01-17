<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Data Donasi</title>
   <link rel="stylesheet" href="css/bootstrap.min.css">
   <link rel="stylesheet" href="css/all.min.css">
   <style>
      body {
         background-color: #f8f9fa;
      }
      .container {
         margin-top: 50px;
         background: white;
         padding: 20px;
         border-radius: 10px;
         box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      }
      h1 {
         margin-bottom: 20px;
         color: #007bff;
      }
      .table-dark {
         background-color: #343a40;
         color: white;
      }
      .btn-primary {
         background-color: #007bff;
         border-color: #007bff;
      }
      .btn-primary:hover {
         background-color: #0056b3;
         border-color: #004085;
      }
   </style>
</head>
<body>
   <div class="container">
      <h1>Data Donasi</h1>
      <a href="tambah_donasi.php" class="btn btn-primary mb-2">Tambah Donasi</a>
      <a href="index.php" class="btn btn-secondary mb-2">Kembali</a>
      <table class="table table-dark table-striped table-hover">
         <thead>
            <tr>
               <th>No</th>
               <th>Nama Donatur</th>
               <th>Nominal</th>
               <th>Metode Pembayaran</th>
               <th>Tanggal Diterima</th>
               <th>Ubah/Hapus</th>
            </tr>
         </thead>
         <tbody>
            <?php
            include 'koneksi.php';

            session_start();
            if ($_SESSION['is_login'] != true) {
               header('Location:login.php?pesan=Silahkan Login Terlebih Dahulu!');
            }

            $query = "SELECT * FROM donasi";
            $result = mysqli_query($conn, $query);

            $no = 0;
            while ($row = mysqli_fetch_array($result)){
               $no++; ?>
            <tr>
               <td><?= $no ?></td>
               <td><?= htmlspecialchars($row['nama']) ?></td>
               <td>Rp. <?= number_format($row['nominal'], 0, ',', '.') ?></td>
               <td><?= htmlspecialchars($row['metode']) ?></td>
               <td><?= date('d-m-Y', strtotime($row['tgl_diterima'])) ?></td>
               <td>
                  <a href="ubah_donasi.php?id=<?= $row['id']?>" class="btn btn-warning"><i class="fa-solid fa-pen-to-square"></i></a>
                  <a href="hapus_donasi.php?id=<?= $row['id']?>" class="btn btn-danger" onclick="return confirm('Apakah kamu yakin?')"><i class="fa-solid fa-trash-can"></i></a>
               </td>
            </tr>
            <?php } ?>
         </tbody>
      </table>
   </div>
   <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
