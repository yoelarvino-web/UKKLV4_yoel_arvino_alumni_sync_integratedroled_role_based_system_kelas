<?php
session_start();
include 'koneksi.php';

$error = ""; 

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password']; // Password input dari form (plain text)

    // 1. Ambil data user berdasarkan username
    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
    $user = mysqli_fetch_assoc($query);

    if ($user) {
        // 2. Verifikasi password hash
        if (password_verify($password, $user['password'])) {
            
            // Login Berhasil
            $_SESSION['login'] = true;
            $_SESSION['id'] = $user['user_id'];
            $_SESSION['role'] = $user['role'];

            // Redirect berdasarkan role
            if ($user['role'] == 'admin' || $user['role'] == 'superadmin') {
                header("Location: dashboard_superadmin.php");
            } else {
                header("Location: dashboard_user.php");
            }
            exit;
            
        } else {
            $error = "Password yang kamu masukkan salah, Bro.";
        }
    } else {
        $error = "Username tidak terdaftar di arsip Telkom School.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Arsip Alumni TELKOM SCHOOL</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
        @keyframes shimmer { 100% { transform: translateX(100%); } }
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }
        .animate-shake { animation: shake 0.5s ease-in-out; }

        /* Kustomisasi Background Gambar PNG Transparan */
        .bg-overlay-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('telkom.png'); /* Menggunakan telkom.png */
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            opacity: 0.25; /* Tingkat transparansi (bisa kamu atur dari 0.0 sampai 1.0) */
            z-index: 0;
        }
    </style>
</head>
<body class="bg-[#f4f1ea] min-h-screen flex items-center justify-center p-6 relative overflow-hidden">

    <!-- Layer Gambar Latar Belakang Transparan -->
    <div class="bg-overlay-image"></div>

    <!-- Dekorasi Lingkaran Glow -->
    <div class="absolute -top-24 -left-24 w-64 h-64 bg-amber-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 z-0"></div>
    <div class="absolute -bottom-24 -right-24 w-64 h-64 bg-[#2c3e50] rounded-full mix-blend-multiply filter blur-3xl opacity-20 z-0"></div>

    <!-- Card Login -->
    <div class="relative bg-white/95 backdrop-blur-sm w-full max-w-[400px] p-10 rounded-2xl shadow-2xl border-t-8 border-[#8b4513] z-10">
        <div class="text-center mb-8">
            <div class="inline-block p-2 bg-white rounded-full shadow-inner mb-4 overflow-hidden border-2 border-gray-100">
                <img src="OIP.jpg" alt="Logo" class="h-16 w-16 object-cover rounded-full">
            </div>
            <h2 class="text-4xl font-serif text-[#2c3e50] tracking-tight">TELKOM SCHOOL</h2>
            <p class="text-gray-400 text-sm mt-1 font-light tracking-wide italic">Arsip Digital Alumni Perpus</p>
        </div>

        <?php if ($error != ""): ?>
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-3 text-red-700 text-xs flex items-center gap-2 rounded animate-shake">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-6">
            <div>
                <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">Username</label>
                <input type="text" name="username" required
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500 focus:bg-white outline-none transition-all text-gray-700"
                    placeholder="Masukkan ID Pengguna...">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">Password</label>
                <input type="password" name="password" required
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500 focus:bg-white outline-none transition-all text-gray-700"
                    placeholder="••••••••">
            </div>

            <button type="submit" name="login" 
                class="group relative w-full bg-[#2c3e50] hover:bg-[#1a252f] text-white py-4 rounded-xl font-bold shadow-lg transition-all transform hover:-translate-y-1 active:scale-95 overflow-hidden">
                <div class="relative flex items-center justify-center gap-3 z-10">
                    <svg class="w-5 h-5 text-amber-400 group-hover:rotate-12 transition-transform" fill="currentColor" viewBox="0 0 24 24">
                        <path d="m15.626 11.769a6 6 0 1 0 -7.252 0 9.008 9.008 0 0 0 -5.374 8.231 3 3 0 0 0 3 3h12a3 3 0 0 0 3-3 9.008 9.008 0 0 0 -5.374-8.231zm-7.626-4.769a4 4 0 1 1 4 4 4 4 0 0 1 -4-4zm10 14h-12a1 1 0 0 1 -1-1 7 7 0 0 1 14 0 1 1 0 0 1 -1 1z"></path>
                    </svg>
                    <span>Log In Sekarang</span>
                </div>
                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/10 to-transparent -translate-x-full group-hover:animate-[shimmer_1.5s_infinite]"></div>
            </button>
        </form>

        <div class="mt-8 text-center space-y-3">
            <p class="text-[11px] text-gray-400">
                Belum punya akun? <a href="register.php" class="text-amber-700 font-bold hover:underline">Daftar Sekarang</a>
            </p>
            <p class="text-[10px] text-gray-400">
                Lupa password? Hubungi <span class="text-[#8b4513] font-semibold">Arsiparis Telkom School</span>
            </p>
        </div>
    </div>
</body>
</html>