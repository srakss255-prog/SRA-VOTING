<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['voter_id'])) {
    $candidate_id = $_POST['candidate_id'];
    $voter_id = $_SESSION['voter_id'];

    // 1. Update jumlah suara di tabel candidates
    $update_vote = mysqli_query($conn, "UPDATE candidates SET jumlah_suara = jumlah_suara + 1 WHERE id = '$candidate_id'");

    // 2. Tandai pemilih sudah memilih agar tidak bisa nyoblos lagi
    $update_voter = mysqli_query($conn, "UPDATE voters SET status = 'sudah' WHERE id = '$voter_id'");

    if ($update_vote && $update_voter) {
        session_destroy();
        echo "<script>alert('Terima kasih! Suara Anda telah masuk.'); window.location='index.php';</script>";
    }
}
?>