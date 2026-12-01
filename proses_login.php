<?php
include 'koneksi.php';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    
    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
        $_SESSION['user_id'] = $data['id'];
        $_SESSION['nama']    = $data['nama'];
        $_SESSION['role']    = $data['role'];

        if ($data['role'] == 'Admin') {
            header("Location: admin.php");
        } elseif ($data['role'] == 'Petugas') {
            header("Location: petugas.php");
        } else {
            header("Location: pelapor.php");
        }
        exit;
    } else {
        header("Location: login.html?error=1");
        exit;
    }
}
?>