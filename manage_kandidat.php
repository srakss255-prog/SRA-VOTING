<?php
include 'config.php';

// Logika Hapus Kandidat
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM candidates WHERE id = '$id'");
    header("Location: manage_kandidat.php?status=deleted");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SRA-VOTING | Kelola Kandidat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8fafc; }
        .glass { background: white; border: 1px solid #e2e8f0; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05); }
    </style>
</head>
<body class="flex min-h-screen">

    <div class="w-72 h-screen sticky top-0 bg-white border-r border-slate-100 p-8 flex flex-col items-center">
        <img src="img/logo_osis.png" class="h-20 mb-4 drop-shadow-md" onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/b/bb/Logo_OSIS.png'">
        <h2 class="text-2xl font-black italic text-sky-600 mb-10 tracking-tighter">SRA-VOTING</h2>
        <nav class="w-full space-y-4">
            <a href="admin_dashboard.php" class="block text-slate-400 p-4 rounded-2xl font-bold text-sm hover:bg-sky-50 hover:text-sky-600 transition">Dashboard</a>
            <a href="manage_kandidat.php" class="block bg-sky-50 text-sky-600 p-4 rounded-2xl font-bold text-sm">Kelola Kandidat</a>
            <a href="#" class="block text-red-400 p-4 rounded-2xl font-bold text-sm hover:bg-red-50 transition mt-20">Logout</a>
        </nav>
    </div>

    <div class="flex-1 p-10">
        <header class="mb-10 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-black uppercase italic tracking-tighter text-slate-800">Kelola Kandidat</h1>
                <p class="text-slate-400 font-bold text-[10px] uppercase tracking-widest">Manajemen Calon Ketua OSIS SMA Trenmatika</p>
            </div>
            <a href="tambah_kandidat.php" class="bg-sky-500 hover:bg-sky-600 text-white px-6 py-3 rounded-xl font-black text-xs uppercase tracking-widest shadow-lg shadow-sky-100 transition-all active:scale-95">
                + Tambah Kandidat
            </a>
        </header>

        <div class="glass rounded-[2.5rem] overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="p-6 text-[10px] font-black uppercase text-slate-400 tracking-widest">No</th>
                        <th class="p-6 text-[10px] font-black uppercase text-slate-400 tracking-widest">Foto</th>
                        <th class="p-6 text-[10px] font-black uppercase text-slate-400 tracking-widest">Nama Lengkap</th>
                        <th class="p-6 text-[10px] font-black uppercase text-slate-400 tracking-widest">Kategori</th>
                        <th class="p-6 text-[10px] font-black uppercase text-slate-400 tracking-widest text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <?php
                    // PERBAIKAN: Menggunakan 'id' sebagai pengganti 'nomor_urut' untuk menghindari error
                    $query = mysqli_query($conn, "SELECT * FROM candidates ORDER BY id ASC");
                    $no = 1;
                    while($row = mysqli_fetch_assoc($query)):
                    ?>
                    <tr class="hover:bg-sky-50/30 transition-colors">
                        <td class="p-6 font-bold text-slate-400">#0<?= $no++ ?></td>
                        <td class="p-6">
                            <img src="img/<?= $row['foto'] ?>" class="w-12 h-12 rounded-xl object-cover border border-slate-100 shadow-sm" onerror="this.src='https://via.placeholder.com/150'">
                        </td>
                        <td class="p-6">
                            <p class="font-black text-slate-700 uppercase italic tracking-tight"><?= $row['nama'] ?></p>
                            <p class="text-[9px] text-slate-400 font-bold tracking-widest">CALON KETUA</p>
                        </td>
                        <td class="p-6">
                            <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase <?= $row['kategori'] == 'Ikhwan' ? 'bg-blue-100 text-blue-600' : 'bg-pink-100 text-pink-600' ?>">
                                <?= $row['kategori'] ?>
                            </span>
                        </td>
                        <td class="p-6">
                            <div class="flex justify-center gap-2">
                                <a href="edit_kandidat.php?id=<?= $row['id'] ?>" class="p-2 bg-amber-50 text-amber-500 rounded-lg hover:bg-amber-500 hover:text-white transition-all">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg>
                                </a>
                                <a href="manage_kandidat.php?hapus=<?= $row['id'] ?>" onclick="return confirm('Hapus kandidat ini?')" class="p-2 bg-red-50 text-red-500 rounded-lg hover:bg-red-500 hover:text-white transition-all">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>