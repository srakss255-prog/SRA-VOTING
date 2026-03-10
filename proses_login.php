<?php
session_start();
include 'config.php';

if (isset($_POST['token'])) {
    $token = mysqli_real_escape_string($conn, $_POST['token']);

    // Mencari token di tabel voters yang statusnya masih 'belum'
    $query = mysqli_query($conn, "SELECT * FROM voters WHERE token = '$token' AND status = 'belum'");
    $data = mysqli_fetch_assoc($query);

    if (mysqli_num_rows($query) > 0) {
        // Jika token benar dan belum dipakai, simpan ke session
        $_SESSION['user_token'] = $token;
        $_SESSION['gender'] = $data['gender'];

        // Arahkan ke bilik suara sesuai gender
        if ($data['gender'] == 'ikhwan') {
            header("Location: bilik_ikhwan.php");
        } else {
            header("Location: bilik_akhwat.php");
        }
    } else {
        // Jika token salah atau sudah pernah dipakai
        echo "<script>alert('Token tidak valid atau sudah digunakan!'); window.location='index.php';</script>";
    }
}
?>