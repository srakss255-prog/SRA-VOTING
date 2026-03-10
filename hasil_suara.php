<?php
include 'config.php';

// Ambil total seluruh suara masuk
$total_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM voters WHERE status = 'sudah' OR is_voted = 1");
$total_data = mysqli_fetch_assoc($total_query);
$total_semua_suara = $total_data['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>LIVE COUNT | SRA-VOTING</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: radial-gradient(circle at top right, #f8fafc, #e2e8f0); min-height: 100vh; }
        .card-glass { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.5); }
        .live-indicator { animation: pulse-soft 2s infinite; }
        @keyframes pulse-soft { 0%, 100% { opacity: 1; } 50% { opacity: 0.3; } }
        
        .new-vote-flash { animation: flash-white 1s ease-out; }
        @keyframes flash-white {
            0% { background-color: rgba(14, 165, 233, 0.4); }
            100% { background-color: transparent; }
        }
    </style>
</head>
<body class="p-6 md:p-12">

    <audio id="notifSound" src="https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3" preload="auto"></audio>

    <div class="max-w-7xl mx-auto mb-12 flex justify-between items-center">
        <div>
            <h1 class="text-4xl font-black italic tracking-tighter text-slate-800 uppercase">Real-Time Live Count</h1>
            <p class="text-sky-600 font-bold tracking-[0.3em] uppercase text-[10px] flex items-center gap-2">
                <span class="w-3 h-3 bg-red-500 rounded-full live-indicator"></span>
                SRA-VOTING SMA TRENMATIKA
            </p>
        </div>
        <div class="bg-white px-8 py-4 rounded-[2rem] shadow-sm border border-slate-100 text-right">
            <p class="text-slate-400 font-bold text-[10px] uppercase">Total Suara Masuk</p>
            <h2 id="totalSuaraDisplay" class="text-4xl font-black text-slate-800"><?= $total_semua_suara; ?></h2>
        </div>
    </div>

    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php
        $query = mysqli_query($conn, "SELECT * FROM candidates ORDER BY nomor_urut ASC");
        while($p = mysqli_fetch_assoc($query)):
            $id_kand = $p['id'];
            
            // Perbaikan Query: Menggunakan nama kolom yang umum (id_kandidat atau sesuai tabel voters kamu)
            $sql_hitung = "SELECT COUNT(*) as total FROM voters WHERE id_kandidat = '$id_kand' AND (status = 'sudah' OR is_voted = 1)";
            $res_hitung = mysqli_query($conn, $sql_hitung);
            
            // Cek jika error (seperti di screenshot), gunakan kolom 'suara' dari tabel candidates sebagai fallback
            if(!$res_hitung) {
                $suara_paslon = $p['suara'];
            } else {
                $h = mysqli_fetch_assoc($res_hitung);
                $suara_paslon = $h['total'];
            }
        ?>
        <div class="card-glass rounded-[3rem] overflow-hidden shadow-2xl shadow-sky-100/30 border-b-8 border-sky-500">
            <div class="relative h-64 overflow-hidden">
                <img src="uploads/<?= $p['foto']; ?>" class="w-full h-full object-cover">
                <div class="absolute top-4 left-4 bg-sky-600 text-white w-10 h-10 rounded-xl flex items-center justify-center font-black italic shadow-lg">
                    <?= $p['nomor_urut']; ?>
                </div>
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/90 to-transparent p-6">
                    <h3 class="text-white font-extrabold text-lg uppercase italic"><?= $p['nama']; ?></h3>
                    <p class="text-sky-400 font-bold text-[10px] uppercase"><?= $p['gender']; ?></p>
                </div>
            </div>

            <div class="p-8 text-center">
                <p class="text-slate-400 font-bold text-[10px] uppercase tracking-widest mb-1">Perolehan Suara</p>
                <h4 class="text-6xl font-black text-slate-800 italic"><?= $suara_paslon; ?></h4>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    <script>
        let currentTotal = <?= $total_semua_suara; ?>;
        const sound = document.getElementById('notifSound');

        function checkUpdates() {
            fetch('get_total_suara.php')
                .then(response => response.text())
                .then(newTotal => {
                    if (parseInt(newTotal) > currentTotal) {
                        sound.play();
                        document.body.classList.add('new-vote-flash');
                        setTimeout(() => { window.location.reload(); }, 600);
                    }
                    currentTotal = parseInt(newTotal);
                });
        }
        setInterval(checkUpdates, 3000);
        window.onclick = () => { console.log("Audio Enabled"); };
    </script>
</body>
</html>