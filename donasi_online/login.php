<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/all.min.css">
</head>
<body class="d-flex justify-content-center align-items-center vh-100" style="background: linear-gradient(135deg, #6e8efb, #a777e3);">
    <div class="card p-4 shadow" style="width: 350px;">
        <h2 class="text-center">Login</h2>
        <?php if (isset($_GET['pesan'])) { ?> 
            <div class="alert alert-danger"><?= $_GET['pesan']?></div>
        <?php } ?>
        <form action="" method="POST">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" name="submit" class="btn btn-primary w-100">Login</button>
            <a href="index.php" class="btn btn-secondary w-100 mt-2 btn-custom">Back To UMS Peduli</a>
        </form>
    </div>
    <script src="js/bootstrap.min.js"></script>
</body>
</html>

<?php
if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == 'admin' && $password == 'admin123') {
        session_start();
        $_SESSION['is_login'] = true;
        header('Location:data_donasi.php');
    } else {
        header('Location:login.php?pesan=Username atau Password salah!!!');
    }
}