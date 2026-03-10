<?php
include 'config.php';
$total_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM voters WHERE status = 'sudah' OR is_voted = 1");
$total_data = mysqli_fetch_assoc($total_query);
echo $total_data['total'];
?>