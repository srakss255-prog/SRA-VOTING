<?php
session_start();
include 'config.php';

// Proteksi Halaman: Jika tidak ada token di session, tendang balik ke login
if(!isset($_SESSION['user_token'])) { 
    header("Location: index.php"); 
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SRA-VOTING | Bilik Suara Ikhwan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #0f172a; }
        .card-glow {
            background: #ffffff !important;
            border-radius: 2.5rem;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid rgba(255,255,255,0.1);
        }
        .card-glow:hover { 
            box-shadow: 0 30px 60px rgba(14, 165, 233, 0.3); 
            transform: translateY(-12px); 
        }
        .photo-container img {
            width: 100%;
            height: 100%;
            object-fit: contain; 
            padding: 8px;
            transform: scale(1.05);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col items-center p-4 md:p-8 text-slate-200">

    <div class="max-w-[90rem] w-full mx-auto">
        
        <header class="text-center mb-12 mt-6 flex flex-col items-center w-full">
            <div class="relative inline-block mb-8">
                <div class="absolute inset-0 bg-white/20 blur-3xl rounded-full scale-150"></div>
                <div class="relative bg-white p-5 rounded-[2rem] shadow-[0_0_50px_rgba(255,255,255,0.2)]">
                    <img src="uploads/logo.png" class="h-24 md:h-28 w-auto drop-shadow-xl" alt="Logo">
                </div>
            </div>
            <h1 class="text-white text-4xl md:text-6xl font-black italic tracking-tighter uppercase mb-4 drop-shadow-lg text-center">
                Bilik Suara Ikhwan
            </h1>
            <div class="flex justify-center">
                <div class="bg-sky-500/20 backdrop-blur-md px-6 py-2 rounded-full border border-sky-500/30">
                    <p class="text-sky-400 font-black uppercase tracking-[0.4em] text-[10px]">
                        Gunakan Hak Suaramu dengan Bijak
                    </p>
                </div>
            </div>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 w-full mx-auto px-2 justify-items-center">
            <?php
            $query = mysqli_query($conn, "SELECT * FROM candidates WHERE gender = 'ikhwan' ORDER BY nomor_urut ASC");
            while($p = mysqli_fetch_assoc($query)):
            ?>
            <div class="card-glow p-4 flex flex-col relative overflow-hidden shadow-2xl w-full">
                <div class="absolute top-4 left-4 bg-sky-500 text-white px-5 py-1.5 rounded-xl font-black text-xl shadow-lg z-10 italic">
                    #0<?= $p['nomor_urut']; ?>
                </div>

                <div class="w-full aspect-[4/3] rounded-[2rem] overflow-hidden mb-6 bg-slate-50 flex items-center justify-center photo-container">
                    <img src="uploads/<?= $p['foto']; ?>" alt="Foto Paslon" onerror="this.src='https://via.placeholder.com/400x300?text=Foto+Tidak+Ada'">
                </div>

                <div class="text-center px-4 pb-4">
                    <h2 class="text-xl md:text-2xl font-black text-slate-800 uppercase mb-6 leading-tight tracking-tighter min-h-[3.5rem] flex items-center justify-center">
                        <?= $p['nama']; ?>
                    </h2>
                    
                    <button onclick="konfirmasiPilihan('<?= $p['nama']; ?>', '<?= $p['id']; ?>')"
                            class="w-full bg-sky-500 hover:bg-sky-600 text-white py-4 rounded-xl font-black tracking-[0.1em] uppercase text-sm md:text-base transition-all active:scale-95 shadow-lg shadow-sky-200">
                        Pilih Sekarang
                    </button>
                </div>
            </div>
            <?php endwhile; ?>
        </div>

        <footer class="mt-20 pb-8 text-center">
            <p class="text-slate-500 font-bold text-[9px] uppercase tracking-[0.4em] opacity-50 italic">SRA-VOTING SYSTEM BY SHAHZADA</p>
        </footer>
    </div>

    <script>
    function konfirmasiPilihan(namaKandidat, idKandidat) {
        Swal.fire({
            title: 'KONFIRMASI PILIHAN',
            text: "Apakah Anda yakin ingin memilih " + namaKandidat + "?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#0ea5e9',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'YA, SAYA YAKIN',
            cancelButtonText: 'BATAL',
            background: '#ffffff',
            borderRadius: '2rem',
            customClass: {
                title: 'text-slate-800 font-black italic'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'proses_voting.php?id=' + idKandidat;
            }
        })
    }
    </script>
</body>
</html>