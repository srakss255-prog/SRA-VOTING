<?php
session_start();
include 'config.php';
if (!isset($_SESSION['pemilih'])) { header("Location: index.php"); exit; }
$gender_user = $_SESSION['gender'];

if (isset($_GET['pilih'])) {
    $id_kandidat = $_GET['pilih'];
    $id_pemilih = $_SESSION['pemilih'];
    mysqli_query($conn, "INSERT INTO votes (candidate_id) VALUES ('$id_kandidat')");
    mysqli_query($conn, "UPDATE pemilih SET status_memilih = 1 WHERE id = '$id_pemilih'");
    session_destroy();
    header("Location: index.php?status=selesai");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SRA-VOTING | Bilik Suara</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
    </style>
</head>
<body class="p-6 md:p-12">
    <div class="max-w-6xl mx-auto">
        <header class="text-center mb-16">
            <img src="img/logo_osis.png" class="h-20 mx-auto mb-4 drop-shadow-sm" onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/b/bb/Logo_OSIS.png'">
            <div class="inline-block bg-sky-100 text-sky-600 px-4 py-1 rounded-full text-[10px] font-black uppercase tracking-widest mb-2">
                Surat Suara Digital
            </div>
            <h1 class="text-4xl font-black italic text-slate-800 uppercase tracking-tighter">Kandidat Ketua OSIS <?= $gender_user ?></h1>
            <div class="h-1 w-20 bg-sky-400 mx-auto mt-4 rounded-full"></div>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            <?php
            $query = mysqli_query($conn, "SELECT * FROM candidates WHERE kategori = '$gender_user'");
            while($row = mysqli_fetch_assoc($query)):
            ?>
            <div class="bg-white rounded-[2.5rem] p-6 border border-slate-100 shadow-xl shadow-slate-200/40 hover:shadow-sky-200/50 hover:border-sky-200 transition-all group">
                <div class="relative mb-6 overflow-hidden rounded-[2rem]">
                    <img src="img/<?= $row['foto'] ?>" class="w-full aspect-[4/5] object-cover group-hover:scale-105 transition-transform duration-700">
                    <div class="absolute bottom-4 right-4 bg-white/90 backdrop-blur px-4 py-2 rounded-2xl shadow-sm">
                        <span class="text-sky-600 font-black text-xl italic">#0<?= $row['id'] ?></span>
                    </div>
                </div>
                
                <h2 class="text-2xl font-black mb-4 text-slate-800 text-center uppercase tracking-tight"><?= $row['nama'] ?></h2>
                
                <div class="bg-slate-50 p-5 rounded-2xl mb-8 border border-slate-100 min-h-[120px]">
                    <p class="text-[9px] text-sky-500 uppercase font-black mb-2 tracking-widest">Visi & Misi:</p>
                    <p class="text-xs text-slate-500 leading-relaxed font-medium italic italic">"<?= $row['visi_misi'] ?>"</p>
                </div>

                <a href="voting.php?pilih=<?= $row['id'] ?>" onclick="return confirm('Apakah Anda yakin memilih paslon ini?')" 
                   class="block w-full bg-sky-500 hover:bg-sky-600 text-white text-center py-4 rounded-2xl font-black tracking-widest transition-all shadow-lg shadow-sky-100 active:scale-95 uppercase">
                   Pilih Paslon
                </a>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>