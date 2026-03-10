<?php
include 'config.php';
session_start();

// Mengambil kandidat khusus akhwat
$query_p = mysqli_query($conn, "SELECT * FROM candidates WHERE gender = 'akhwat' ORDER BY nomor_urut ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SRA-VOTING | Bilik Akhwat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #0f172a; 
        }
        .card-glass {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 3rem;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .card-glass:hover {
            transform: translateY(-12px);
            box-shadow: 0 30px 60px rgba(244, 114, 182, 0.2);
        }
        /* Perbaikan: Ukuran foto diperbesar secara maksimal */
        .photo-container img {
            width: 100%;
            height: 100%;
            object-fit: contain; 
            padding: 5px; /* Padding diperkecil agar foto terlihat lebih besar */
            transform: scale(1.05); /* Sedikit zoom in agar lebih memenuhi frame */
        }
    </style>
</head>
<body class="min-h-screen flex flex-col items-center p-6 md:p-12">

    <div class="text-center mb-16 mt-8 w-full">
        <div class="relative inline-block mb-10">
            <div class="absolute inset-0 bg-white/20 blur-3xl rounded-full scale-150"></div>
            <div class="relative bg-white p-6 rounded-[2.5rem] shadow-[0_0_50px_rgba(255,255,255,0.2)]">
                 <img src="uploads/logo.png" class="h-28 md:h-32 w-auto drop-shadow-xl" alt="Logo">
            </div>
        </div>
        
        <h1 class="text-white text-5xl md:text-6xl font-black italic tracking-tighter uppercase mb-4 drop-shadow-lg">
            Bilik Suara Akhwat
        </h1>
        
        <div class="flex justify-center">
            <div class="bg-rose-500/20 backdrop-blur-md px-8 py-3 rounded-full border border-rose-500/30">
                <p class="text-rose-400 font-black uppercase tracking-[0.5em] text-[11px]">
                    Gunakan Hak Suaramu Dengan Bijak
                </p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 max-w-6xl w-full">
        <?php while($p = mysqli_fetch_assoc($query_p)): ?>
        <div class="card-glass p-4 flex flex-col relative overflow-hidden shadow-2xl">
            <div class="absolute top-6 left-6 bg-rose-500 text-white px-6 py-2 rounded-2xl font-black text-2xl shadow-lg z-10 italic">
                #<?= $p['nomor_urut']; ?>
            </div>

            <div class="w-full aspect-[4/3] rounded-[2.5rem] overflow-hidden mb-8 bg-slate-50 photo-container flex items-center justify-center">
                <img src="uploads/<?= $p['foto']; ?>" alt="Foto Paslon">
            </div>

            <div class="text-center px-6 pb-6">
                <h2 class="text-3xl font-black text-slate-800 uppercase mb-8 leading-tight tracking-tighter min-h-[4rem] flex items-center justify-center">
                    <?= $p['nama']; ?>
                </h2>
                
                <button onclick="konfirmasiPilih('<?= $p['id']; ?>', '<?= $p['nama']; ?>')" 
                        class="w-full bg-rose-500 hover:bg-rose-600 text-white font-black py-6 rounded-2xl uppercase tracking-[0.2em] text-lg transition-all active:scale-95 shadow-lg shadow-rose-200">
                    Pilih Sekarang
                </button>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    <footer class="mt-24 pb-10">
        <p class="text-slate-500 font-bold text-[10px] uppercase tracking-[0.5em] opacity-50 italic">SRA-VOTING SYSTEM BY SHAHZADA</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    function konfirmasiPilih(id, nama) {
        Swal.fire({
            title: 'KONFIRMASI',
            text: "Pilih " + nama + " sebagai pilihanmu?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#f43f5e',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'YA, PILIH',
            cancelButtonText: 'BATAL',
            background: '#ffffff',
            borderRadius: '2.5rem',
            customClass: {
                title: 'font-black italic',
                confirmButton: 'rounded-xl font-bold uppercase tracking-widest',
                cancelButton: 'rounded-xl font-bold uppercase tracking-widest'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'proses_voting.php?id=' + id;
            }
        })
    }
    </script>
</body>
</html>