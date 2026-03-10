<?php
session_start();
include 'config.php';

if (isset($_POST['login'])) {
    $token = mysqli_real_escape_string($conn, $_POST['token']);
    $query = mysqli_query($conn, "SELECT * FROM pemilih WHERE password_token = '$token' AND status_memilih = 0");

    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
        $_SESSION['voter_id'] = $data['id'];
        $_SESSION['gender']   = $data['gender'];

        if ($data['gender'] == 'ikhwan') {
            header("Location: voting_ikhwan.php");
        } else {
            header("Location: voting_akhwat.php");
        }
        exit();
    } else {
        echo "<script>alert('Token salah atau sudah digunakan!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SRA-VOTING | Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;800&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: linear-gradient(135deg, #1e3a8a 0%, #1e1b4b 100%); 
            min-height: 100vh;
        }
    </style>
</head>
<body class="flex items-center justify-center p-6">

    <div class="w-full max-w-lg bg-white rounded-[3rem] p-10 md:p-14 shadow-[0_25px_60px_rgba(0,0,0,0.5)] border border-white/20">
        
        <div class="text-center">
            <div class="inline-block p-1 mb-6">
                <img src="uploads/logo.png" alt="Logo Sekolah" class="w-28 h-28 object-contain">
            </div>

            <h1 class="text-slate-800 text-3xl font-black tracking-tight uppercase mb-1">
    Welcome to <span class="text-blue-600">SRA-VOTING</span>
</h1>
<p class="text-slate-400 text-xs font-bold tracking-[0.3em] uppercase mb-4">
    SMA Trenmatika
</p>

<div class="h-px w-full bg-slate-100 mb-6"></div>

<h2 class="text-slate-700 text-lg font-extrabold uppercase tracking-widest mb-4">
    Masukkan Token
</h2>
            
            <form action="proses_login.php" method="POST" class="space-y-6">
                <div>
                    <input type="text" name="token" required placeholder="Token Anda..." 
                           class="w-full px-6 py-5 bg-slate-50 border-2 border-slate-100 rounded-3xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all text-center font-bold text-slate-700 placeholder:text-slate-300 text-lg">
                </div>

                <button type="submit" 
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white py-5 rounded-3xl font-black uppercase tracking-[0.2em] shadow-xl transition-all active:scale-95 text-sm">
                    Masuk Bilik Suara
                </button>
            </form>

            <p class="mt-8 text-slate-400 text-[10px] font-bold uppercase tracking-widest leading-relaxed">
                Pastikan token sesuai dengan<br> yang diberikan panitia
            </p>
        </div>
    </div>

</body>
</html>