<?php
// Tampilkan error jika ada masalah
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
include 'config.php';

// Proteksi Login
if (!isset($_SESSION['voter_id'])) {
    die("Sesi habis. Silakan login kembali di index.php");
}

// Ambil data paslon
$query = mysqli_query($conn, "SELECT * FROM candidates WHERE gender = 'akhwat' ORDER BY nomor_urut ASC");
if (!$query) {
    die("Gagal mengambil data: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SRA-VOTING | Bilik Akhwat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;800&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: linear-gradient(135deg, #d61c71 0%, #701a75 100%);
        }
        .card-paslon {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 3rem;
            transition: all 0.4s ease;
        }
    </style>
</head>
<body class="min-h-screen p-10 flex flex-col items-center">

    <div class="text-center mb-16 text-white">
        <h1 class="text-5xl font-extrabold uppercase tracking-widest drop-shadow-md">BILIK SUARA AKHWAT</h1>
        <p class="font-bold opacity-80 mt-2">SMA TRENMATIKA</p>
    </div>

    <div class="flex flex-wrap justify-center gap-10 w-full max-w-6xl">
        <?php if(mysqli_num_rows($query) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($query)): ?>
            <div class="card-paslon p-10 shadow-2xl w-full max-w-[350px] text-center hover:-translate-y-3">
                <div class="bg-gradient-to-tr from-[#d61c71] to-[#701a75] w-16 h-16 rounded-full flex items-center justify-center text-white text-3xl font-black mx-auto mb-6 shadow-lg">
                    <?= $row['nomor_urut']; ?>
                </div>
                
                <div class="aspect-square overflow-hidden rounded-[2rem] mb-8 border-4 border-pink-50 shadow-inner">
                    <img src="uploads/<?= $row['foto']; ?>" class="w-full h-full object-cover" onerror="this.src='https://via.placeholder.com/400'">
                </div>

                <h2 class="text-2xl font-extrabold text-slate-800 mb-10 uppercase tracking-tight"><?= $row['nama']; ?></h2>
                
                <form action="proses_pilih.php" method="POST">
                    <input type="hidden" name="candidate_id" value="<?= $row['id']; ?>">
                    <button type="submit" class="w-full bg-[#d61c71] hover:bg-[#b0165c] text-white py-4 rounded-2xl font-black uppercase tracking-widest transition-all active:scale-95 shadow-md">
                        COBLOS
                    </button>
                </form>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="bg-white/20 p-10 rounded-3xl border-2 border-dashed text-white text-center">
                <p class="text-xl font-bold">DATA PASLON TIDAK DITEMUKAN!</p>
                <p class="text-sm">Pastikan kolom 'gender' di database isinya 'akhwat'.</p>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>