<?php
session_start();
include 'config.php';

if (isset($_GET['id'])) {
    $id_kandidat = $_GET['id'];
    $token = $_SESSION['user_token'];

    // A. UPDATE TABEL CANDIDATES (Ini yang membuat angka di monitoring berubah)
    // Pastikan nama kolomnya benar 'suara'
    $update_suara = mysqli_query($conn, "UPDATE candidates SET suara = suara + 1 WHERE id = '$id_kandidat'");

    // B. UPDATE TABEL VOTERS (Agar token tidak bisa dipakai lagi)
    $update_voter = mysqli_query($conn, "UPDATE voters SET status = 'sudah', is_voted = 1 WHERE token = '$token'");

    if ($update_suara && $update_voter) {
        // Hapus session token agar user otomatis logout setelah memilih
        session_destroy();
        
        // Tampilkan halaman berhasil
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <body style='background:#0f172a; font-family:sans-serif;'>
        <script>
            setTimeout(function() {
                Swal.fire({
                    icon: 'success',
                    title: 'BERHASIL!',
                    text: 'Suara Anda telah resmi masuk ke sistem.',
                    confirmButtonColor: '#0ea5e9',
                    background: '#1e293b',
                    color: '#fff'
                }).then(() => {
                    window.location.href = 'index.php';
                });
            }, 100);
        </script>
        </body>";
    } else {
        echo "Gagal memproses suara: " . mysqli_error($conn);
    }
}
?>