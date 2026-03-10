<?php
session_start();
include 'config.php';

// Proteksi akses
if (!isset($_SESSION['voter_id']) || $_SESSION['gender'] !== 'ikhwan') {
    header("Location: index.php");
    exit();
}

$query = mysqli_query($conn, "SELECT * FROM candidates WHERE gender = 'ikhwan' ORDER BY nomor_urut ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SRA-VOTING | Bilik Ikhwan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: linear-gradient(135deg, #1e3a8a 0%, #1e1b4b 100%); min-height: 100vh; }
        .custom-scroll::-webkit-scrollbar { height: 8px; }
        .custom-scroll::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.3); border-radius: 10px; }
    </style>
</head>
<body class="p-8 flex flex-col items-center">

    <div class="text-center mb-12 text-white">
        <h1 class="text-4xl font-black uppercase tracking-tighter">Bilik Suara Ikhwan</h1>
        <p class="text-xs tracking-[0.3em] text-blue-300">SMA TRENMATIKA</p>
    </div>

    <div class="flex flex-row flex-nowrap gap-8 overflow-x-auto pb-10 px-4 custom-scroll">
        
        <?php while($row = mysqli_fetch_assoc($query)): ?>
        <div class="bg-white rounded-[3rem] p-8 shadow-2xl w-[320px] flex-shrink-0 text-center">
            
            <div class="flex justify-center mb-6">
                <div class="bg-blue-600 w-16 h-16 rounded-full flex items-center justify-center text-white text-3xl font-bold shadow-lg">
                    <?= $row['nomor_urut']; ?>
                </div>
            </div>
            
            <div class="relative aspect-square overflow-hidden rounded-[2rem] mb-6 border-4 border-slate-100 bg-slate-200">
                <img src="uploads/<?= $row['foto']; ?>?v=<?= time(); ?>" class="w-full h-full object-cover">
            </div>

            <h2 class="text-xl font-bold text-slate-800 mb-8 uppercase">
                <?= $row['nama'] ?? 'Kandidat'; ?>
            </h2>
            
            <form action="proses_pilih.php" method="POST">
                <input type="hidden" name="candidate_id" value="<?= $row['id']; ?>">
                <button type="submit" onclick="return confirm('Pilih nomor <?= $row['nomor_urut']; ?>?')"
                        class="w-full bg-blue-700 hover:bg-blue-800 text-white py-4 rounded-xl font-black transition-transform active:scale-95">
                    COBLOS
                </button>
            </form>
        </div>
        <?php endwhile; ?>

    </div>
</body>
</html>