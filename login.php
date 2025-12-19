<?php
session_start();
include "koneksi.php";

if (isset($_POST['login'])) {

    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    $query = mysqli_query($koneksi, "
        SELECT * FROM petugas 
        WHERE Username = '$username'
        LIMIT 1
    ");

    if (mysqli_num_rows($query) === 1) {
        $data = mysqli_fetch_assoc($query);

        if ($password == $data['Password']) {

            $_SESSION['PetugasID']  = $data['PetugasID'];
            $_SESSION['Nama']       = $data['NamaPetugas'];
            $_SESSION['Level']      = $data['Level'];

            if ($data['Level'] == "Admin") {
                header("Location: admin/index.php");
                exit();
            } else {
                header("Location: petugas/index.php");
                exit();
            }

        } else {
            $error = "Password salah!";
        }

    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="card shadow-sm p-4" style="width: 380px;">

        <h3 class="text-center mb-4">Login Sistem</h3>

        <?php if (!empty($error)) : ?>
            <div class="alert alert-danger">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form action="" method="post">

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input 
                    type="text"
                    name="username"
                    class="form-control"
                    placeholder="Masukkan username"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input 
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Masukkan password"
                    required>
            </div>

            <button type="submit" name="login" class="btn btn-primary w-100">
                Masuk
            </button>
        </form>

    </div>
</div>

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
