<?php 
include 'config.php'; 

if(isset($_POST['buat_token'])){
    $jumlah = $_POST['jumlah'];
    $gender = $_POST['gender'];
    
    for($i=1; $i<=$jumlah; $i++){
        // Membuat token acak 6 karakter unik
        $token = substr(str_shuffle("ABCDEFGHJKLMNPQRSTUVWXYZ23456789"), 0, 6);
        mysqli_query($conn, "INSERT INTO pemilih (password_token, gender, status_memilih) VALUES ('$token', '$gender', 0)");
    }
    echo "<script>alert('Berhasil membuat $jumlah token $gender!'); window.location='admin_dashboard.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SRA-VOTNG | Resmi OSIS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        body { background: #020617; } /* Deep Night Blue */
        .glass { background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.1); }
        .logo-shadow { filter: drop-shadow(0 0 10px rgba(59, 130, 246, 0.4)); }
    </style>
</head>
<body class="text-white flex items-center justify-center min-h-screen p-6 font-sans">
    
    <div class="glass p-10 rounded-[2.5rem] shadow-2xl w-full max-w-md animate__animated animate__zoomIn">
        
        <div class="text-center mb-10 flex flex-col items-center">
            <img src="img/logo_osis.png" alt="Logo OSIS" class="h-24 w-auto mb-6 logo-shadow">
            <h1 class="text-4xl font-black text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-indigo-400 tracking-tighter italic">SRA-VOTING</h1>
            <p class="text-slate-400 mt-2 text-sm tracking-wide">Penerbitan Token Resmi SMA Trenmatika</p>
        </div>
        
        <form method="POST" class="space-y-6">
            <div>
                <label class="block text-slate-400 text-xs mb-2 ml-1 uppercase font-bold tracking-widest">Jumlah Token</label>
                <input type="number" name="jumlah" required placeholder="Misal: 100" 
                    class="w-full bg-slate-800/50 border border-slate-700 p-4 rounded-2xl outline-none focus:border-blue-500 transition-all text-xl font-bold">
            </div>
            
            <div>
                <label class="block text-slate-400 text-xs mb-2 ml-1 uppercase font-bold tracking-widest">Kategori</label>
                <select name="gender" class="w-full bg-slate-800/50 border border-slate-700 p-4 rounded-2xl outline-none focus:border-blue-500 transition-all text-base">
                    <option value="Ikhwan">IKHWAN (Laki-laki)</option>
                    <option value="Akhwat">AKHWAT (Perempuan)</option>
                </select>
            </div>

            <button type="submit" name="buat_token" 
                class="w-full bg-blue-600 hover:bg-blue-500 py-5 rounded-2xl font-black text-lg shadow-lg shadow-blue-600/30 transform transition hover:scale-[1.03] active:scale-95">
                TERBITKAN SEKARANG
            </button>
        </form>
        
        <div class="mt-10 border-t border-slate-800 pt-6 text-center text-slate-500 text-xs tracking-widest font-medium uppercase italic">
            Developed for OSIS SMA TRENMATIKA by Shahzada
        </div>
    </div>
</body>
</html>