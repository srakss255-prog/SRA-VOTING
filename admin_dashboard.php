<?php
include 'config.php';

// 1. LOGIKA GENERATE TOKEN
if (isset($_POST['buat_token'])) {
    $jumlah = $_POST['jumlah'];
    $gender = $_POST['gender'];
    for ($i = 0; $i < $jumlah; $i++) {
        $token = substr(str_shuffle("0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 6);
        mysqli_query($conn, "INSERT INTO voters (token, gender, status, is_voted) VALUES ('$token', '$gender', 'belum', 0)");
    }
    header("Location: admin_dashboard.php?status=success");
}

// 2. LOGIKA HAPUS TOKEN SATUAN
if (isset($_GET['hapus_id'])) {
    $id = $_GET['hapus_id'];
    mysqli_query($conn, "DELETE FROM voters WHERE id = '$id'");
    header("Location: admin_dashboard.php?status=deleted");
}

// 3. LOGIKA RESET SEMUA
if (isset($_POST['reset_semua'])) {
    mysqli_query($conn, "UPDATE candidates SET suara = 0"); 
    mysqli_query($conn, "DELETE FROM voters");
    mysqli_query($conn, "ALTER TABLE voters AUTO_INCREMENT = 1");
    header("Location: admin_dashboard.php?status=reset_done");
}

// --- DATA STATISTIK UTAMA ---
$total_voters = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM voters"));
$suara_masuk  = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM voters WHERE status = 'sudah' OR is_voted = 1"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SRA-VOTING | Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8fafc; color: #1e293b; }
        .glass { background: white; border: 1px solid #e2e8f0; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05); }
    </style>
    <script>
        // Auto refresh setiap 5 detik untuk monitoring real-time
        setTimeout(function(){
           window.location.reload();
        }, 5000);
    </script>
</head>
<body class="flex min-h-screen">

    <div class="w-72 h-screen sticky top-0 bg-white border-r border-slate-100 p-8 flex flex-col items-center">
        <img src="uploads/logo.png" class="h-20 mb-4 drop-shadow-md">
        <h2 class="text-2xl font-black italic text-sky-600 mb-10 tracking-tighter text-center">SRA-VOTING</h2>
        <nav class="w-full space-y-4">
            <a href="admin_dashboard.php" class="block bg-sky-50 text-sky-600 p-4 rounded-2xl font-bold text-sm">Dashboard</a>
            <a href="manage_kandidat.php" class="block text-slate-400 p-4 rounded-2xl font-bold text-sm hover:text-sky-500 transition">Kelola Kandidat</a>
            <a href="logout.php" class="block text-red-400 p-4 rounded-2xl font-bold text-sm hover:bg-red-50 transition mt-20">Logout</a>
        </nav>
        <p class="mt-auto text-[8px] text-slate-300 font-bold uppercase tracking-widest italic">sistem by Shahzada</p>
    </div>

    <div class="flex-1 p-10">
        <header class="mb-10 flex justify-between items-end">
            <div>
                <h1 class="text-3xl font-black uppercase italic tracking-tighter">Admin Panel</h1>
                <p class="text-slate-400 font-bold text-[10px] uppercase tracking-widest">Inovasi Digital SMA Trenmatika</p>
            </div>
            <div class="flex items-center gap-4">
                <a href="cetak_token.php" target="_blank" class="flex items-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white px-6 py-3 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all active:scale-95 shadow-lg shadow-emerald-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Cetak Laporan
                </a>
                <span class="text-[10px] font-black text-emerald-500 bg-emerald-50 px-4 py-1 rounded-full uppercase tracking-widest">Sistem Aktif</span>
            </div>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-10">
            <div class="glass p-8 rounded-[2.5rem] border-t-4 border-sky-500">
                <h3 class="font-black text-sky-600 mb-6 flex items-center gap-2 italic uppercase tracking-tighter text-lg">⚡ Generate Token</h3>
                <form method="POST" class="space-y-5">
                    <input type="number" name="jumlah" placeholder="Contoh: 50" required class="w-full bg-slate-50 border border-slate-100 p-4 rounded-xl outline-none focus:border-sky-400 transition font-bold">
                    <select name="gender" class="w-full bg-slate-50 border border-slate-100 p-4 rounded-xl font-bold uppercase">
                        <option value="ikhwan">IKHWAN</option>
                        <option value="akhwat">AKHWAT</option>
                    </select>
                    <button type="submit" name="buat_token" class="w-full bg-sky-500 hover:bg-sky-600 text-white py-4 rounded-xl font-black tracking-widest uppercase transition-all active:scale-95">Terbitkan Sekarang</button>
                </form>
            </div>

            <div class="lg:col-span-2 grid grid-cols-2 gap-6">
                <div class="glass p-8 rounded-[2.5rem] text-center relative overflow-hidden">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Pemilih</p>
                    <h2 class="text-5xl font-black mt-2 text-slate-800 italic"><?= $total_voters; ?></h2>
                </div>
                <div class="glass p-8 rounded-[2.5rem] text-center border-b-4 border-emerald-400">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Suara Masuk</p>
                    <h2 class="text-5xl font-black mt-2 text-emerald-500 italic"><?= $suara_masuk; ?></h2>
                </div>
            </div>
        </div>

        <h3 class="text-[10px] font-black uppercase text-slate-400 tracking-[0.2em] italic mb-6">Live Monitoring Hasil Suara</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <?php
            $query_p = mysqli_query($conn, "SELECT * FROM candidates ORDER BY gender, nomor_urut ASC");
            while($p = mysqli_fetch_assoc($query_p)):
                $id_kand = $p['id'];
                $hitung = mysqli_query($conn, "SELECT COUNT(*) as total FROM voters WHERE id_kandidat = '$id_kand' AND (status = 'sudah' OR is_voted = 1)");
                $h = mysqli_fetch_assoc($hitung);
                $suara_tampil = ($h['total'] > 0) ? $h['total'] : $p['suara'];
            ?>
            <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm flex items-center gap-4 group">
                <div class="w-14 h-14 rounded-2xl overflow-hidden flex-shrink-0 bg-slate-100">
                    <img src="uploads/<?= $p['foto']; ?>" class="w-full h-full object-cover">
                </div>
                <div class="flex-grow">
                    <p class="text-[8px] font-black uppercase text-sky-500">Paslon <?= $p['nomor_urut']; ?> (<?= $p['gender']; ?>)</p>
                    <h4 class="font-black text-slate-800 uppercase text-sm truncate"><?= $p['nama']; ?></h4>
                </div>
                <div class="text-right">
                    <p class="text-3xl font-black text-sky-600"><?= $suara_tampil; ?></p>
                </div>
            </div>
            <?php endwhile; ?>
        </div>

        <div class="glass p-8 rounded-[2.5rem]">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-[10px] font-black uppercase text-slate-400 tracking-[0.2em] italic">Monitoring Token Terbaru</h3>
                <form method="POST" onsubmit="return confirm('Hapus SEMUA token & reset hasil suara?')">
                    <button type="submit" name="reset_semua" class="text-[9px] font-black text-red-500 border border-red-100 px-4 py-1.5 rounded-xl uppercase hover:bg-red-50 transition">Reset Database</button>
                </form>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <?php
                $res = mysqli_query($conn, "SELECT * FROM voters ORDER BY id DESC LIMIT 10");
                while($row = mysqli_fetch_array($res)):
                    $is_done = ($row['status'] == 'sudah' || $row['is_voted'] == 1);
                    $status_color = $is_done ? 'text-emerald-500 bg-emerald-50 border-emerald-100' : 'text-slate-400 bg-white border';
                    $status_text = $is_done ? 'SUDAH' : 'BELUM';
                ?>
                <div class="flex justify-between items-center bg-slate-50 p-4 rounded-2xl border border-slate-100">
                    <div class="flex items-center gap-4">
                        <span class="font-mono font-bold text-sky-600 tracking-widest text-lg"><?= $row['token'] ?></span>
                        <span class="text-[8px] font-black uppercase px-3 py-1 rounded-full text-slate-400 border"><?= $row['gender'] ?></span>
                        <span class="text-[8px] font-black uppercase px-3 py-1 rounded-full border <?= $status_color; ?>"><?= $status_text ?></span>
                    </div>
                    <a href="admin_dashboard.php?hapus_id=<?= $row['id'] ?>" onclick="return confirm('Hapus token ini?')">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-300 hover:text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                    </a>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</body>
</html>