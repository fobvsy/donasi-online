<?php
session_start();
if (!isset($_SESSION['is_login']) || $_SESSION['is_login'] != true) {
   header('Location:login.php?pesan=Silakan Login Terlebih Dahulu!');
   exit();
}
include 'koneksi.php';

$id = $_GET['id'];
$query = "SELECT * FROM donasi WHERE id=$id";
$result = mysqli_query($conn, $query);
$data_donasi = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Ubah Donasi</title>
   <link rel="stylesheet" href="css/bootstrap.min.css">
   <link rel="stylesheet" href="css/all.min.css">
</head>
<body class="bg-light">
   <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
      <div class="container">
         <a href="index.php" class="navbar-brand fw-bold">UMS Peduli</a>
         <a href="logout.php" class="btn btn-danger">Logout</a>
      </div>
   </nav>
   <div class="container mt-5">
      <div class="row justify-content-center">
         <div class="col-md-6">
            <div class="card shadow-lg p-4">
               <h2 class="text-center mb-4">Ubah Data Donasi</h2>
               <form action="" method="post">
                  <div class="mb-3">
                     <label for="tbnamapengirim" class="form-label">Nama Pengirim</label>
                     <input type="text" id="tbnamapengirim" name="nama" class="form-control" value="<?= $data_donasi['nama']?>" required>
                  </div>
                  <div class="mb-3">
                     <label for="tbnominal" class="form-label">Nominal</label>
                     <input type="number" id="tbnominal" name="nominal" class="form-control" value="<?= $data_donasi['nominal']?>" required>
                  </div>
                  <div class="mb-3">
                     <label class="form-label">Metode Pembayaran</label>
                     <div class="form-check">
                        <input type="radio" name="metode" id="tbshopeepay" class="form-check-input" value="Shopeepay" <?= ($data_donasi['metode'] == 'Shopeepay') ? 'checked' : '' ?>>
                        <label for="tbshopeepay" class="form-check-label">Shopeepay</label>
                     </div>
                     <div class="form-check">
                        <input type="radio" name="metode" id="tbqris" class="form-check-input" value="Qris" <?= ($data_donasi['metode'] == 'Qris') ? 'checked' : '' ?>>
                        <label for="tbqris" class="form-check-label">Qris</label>
                     </div>
                     <div class="form-check">
                        <input type="radio" name="metode" id="tbgopay" class="form-check-input" value="Gopay" <?= ($data_donasi['metode'] == 'Gopay') ? 'checked' : '' ?>>
                        <label for="tbgopay" class="form-check-label">Gopay</label>
                     </div>
                     <div class="form-check">
                        <input type="radio" name="metode" id="tbtransfer" class="form-check-input" value="Transfer" <?= ($data_donasi['metode'] == 'Transfer') ? 'checked' : '' ?>>
                        <label for="tbtransfer" class="form-check-label">Transfer</label>
                     </div>
                  </div>
                  <div class="d-grid gap-2">
                     <button type="submit" name="submit" class="btn btn-primary">Simpan Data</button>
                     <button type="reset" name="reset" class="btn btn-secondary">Reset Form</button>
                  </div>
               </form>
            </div>
         </div>
      </div>
   </div>
   <script src="js/bootstrap.min.js"></script>
</body>
</html>

<?php
if (isset($_POST['submit'])) {
   $nama = $_POST['nama'];
   $nominal = $_POST['nominal'];
   $metode = $_POST['metode'];

   $query = "UPDATE donasi SET nama='$nama', nominal='$nominal', metode='$metode' WHERE id=$id";
   $result = mysqli_query($conn, $query);
   if ($result) {
      header("Location:data_donasi.php");
      exit();
   }
}
