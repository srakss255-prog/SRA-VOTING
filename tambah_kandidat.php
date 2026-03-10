<?php
include 'config.php';

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $kategori = $_POST['gender'];
    $visi = $_POST['visi'];
    $misi = $_POST['misi'];
    
    // Logika Upload Foto
    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];
    $path = "img/" . $foto;

    if (move_uploaded_file($tmp, $path)) {
        $query = "INSERT INTO candidates (nama, kategori, visi, misi, foto) VALUES ('$nama', '$kategori', '$visi', '$misi', '$foto')";
        if (mysqli_query($conn, $query)) {
            header("Location: manage_kandidat.php?status=success");
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SRA-VOTING | Tambah Kandidat</title>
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
        <h2 class="text-2xl font-black italic text-sky-600 mb-10 tracking-tighter text-center">SRA-VOTING</h2>
        <nav class="w-full space-y-4">
            <a href="admin_dashboard.php" class="block text-slate-400 p-4 rounded-2xl font-bold text-sm hover:bg-sky-50 hover:text-sky-600 transition">Dashboard</a>
            <a href="manage_kandidat.php" class="block bg-sky-50 text-sky-600 p-4 rounded-2xl font-bold text-sm">Kelola Kandidat</a>
        </nav>
    </div>

    <div class="flex-1 p-10 flex justify-center items-start">
        <div class="w-full max-w-2xl">
            <header class="mb-10">
                <h1 class="text-3xl font-black uppercase italic tracking-tighter text-slate-800">Tambah Kandidat</h1>
                <p class="text-slate-400 font-bold text-[10px] uppercase tracking-widest">Input Data Calon Ketua OSIS Baru</p>
            </header>

            <form action="" method="POST" enctype="multipart/form-data" class="glass p-10 rounded-[2.5rem] space-y-6">
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 tracking-widest">Nama Lengkap</label>
                        <input type="text" name="nama" required class="w-full bg-slate-50 border border-slate-100 p-4 rounded-xl outline-none focus:border-sky-400 transition font-bold">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 tracking-widest">Kategori</label>
                        <select name="gender" class="w-full bg-slate-50 border border-slate-100 p-4 rounded-xl outline-none font-bold">
                            <option value="Ikhwan">IKHWAN (Laki-laki)</option>
                            <option value="Akhwat">AKHWAT (Perempuan)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 tracking-widest">Foto Kandidat</label>
                    <input type="file" name="foto" required class="w-full bg-slate-50 border border-slate-100 p-4 rounded-xl outline-none focus:border-sky-400 transition">
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 tracking-widest">Visi</label>
                    <textarea name="visi" rows="3" required class="w-full bg-slate-50 border border-slate-100 p-4 rounded-xl outline-none focus:border-sky-400 transition font-bold"></textarea>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 tracking-widest">Misi</label>
                    <textarea name="misi" rows="3" required class="w-full bg-slate-50 border border-slate-100 p-4 rounded-xl outline-none focus:border-sky-400 transition font-bold" placeholder="Gunakan tanda koma (,) untuk memisahkan poin misi"></textarea>
                </div>

                <div class="flex gap-4 pt-4">
                    <button type="submit" name="simpan" class="flex-1 bg-sky-500 hover:bg-sky-600 text-white py-4 rounded-2xl font-black tracking-widest shadow-lg shadow-sky-100 transition-all uppercase active:scale-95">
                        Simpan Data
                    </button>
                    <a href="manage_kandidat.php" class="px-8 py-4 rounded-2xl font-black text-slate-400 hover:bg-slate-100 transition uppercase text-xs flex items-center">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>