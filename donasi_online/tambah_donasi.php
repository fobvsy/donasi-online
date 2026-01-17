<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Tambah Donasi</title>
   <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
      <h1>Tambah Data Donasi</h1>

      <form action="" method="POST">
         <label for="tbnamapengirim">Nama Pengirim</label>
         <input type="text" name="nama" id="tbnamapengirim" class="form-control">
         <label for="tbnominal">Nominal</label>
         <input type="number" name="nominal" id="tbnominal" class="form-control">
         <label for="">Metode Pembayaran</label>
         <div class="form-check">
            <label for="tbshopee" class="form-label">Shopeepay</label>
            <input type="radio" name="metode" id="tbshopee" class="form-check-input" value="Shopeepay">
         </div>
         <div class="form-check">
            <label for="tbqris" class="form-label">Qris</label>
            <input type="radio" name="metode" id="tbqris" class="form-check-input" value="Qris">
         </div>
         <div class="form-check">
            <label for="tbgopay" class="form-label">Gopay</label>
            <input type="radio" name="metode" id="tbgopay" class="form-check-input" value="Gopay">
         </div>
         <div class="form-check">
            <label for="tbtransfer" class="form-label">Transfer</label>
            <input type="radio" name="metode" id="tbtransfer" class="form-check-input" value="Transfer">
         </div>
         <button type="submit" name="submit" class="btn btn-primary" id="btn-simpan">Simpan Data</button>
         <button type="reset" class="btn btn-secondary">Reset</button>
      </form>
   </div>
   <script src="js/bootstrap.min.js"></script>
   <script>
      document.getElementById('btn-simpan').addEventListener('click', function() {
            // Menampilkan SweetAlert setelah tombol diklik
            Swal.fire({
               title: 'Berhasil!',
               text: 'Tombol telah ditekan.',
               icon: 'success',
               confirmButtonText: 'OK'
            });
      });
   </script>
</body>
</html>

<?php
include 'koneksi.php';// Sertakan file koneksi

session_start();
if ($_SESSION['is_login'] != true) {
   header('Location:login.php?pesan=Silahkan Login Terlebih Dahulu!');
}

if (isset($_POST['submit'])) {
      $nama = $_POST['nama'];
      $nominal = $_POST['nominal'];
      $metode = $_POST['metode'];

    // Query untuk menyimpan data
      $query = "INSERT INTO donasi(nama, nominal, metode) VALUES ('$nama', '$nominal', '$metode')";
      $result = mysqli_query($conn, $query);

      if ($result) {
         header('Location: data_donasi.php'); // Redirect ke halaman data donasi
      }
}