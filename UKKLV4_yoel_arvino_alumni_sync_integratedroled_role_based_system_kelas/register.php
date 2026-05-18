<?php
// 1. Pengaturan Error & Koneksi
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'koneksi.php';

$message = "";
$status = "";

// 2. Logika Registrasi
if (isset($_POST['register'])) {
    // Sanitasi input untuk mencegah SQL Injection dasar
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $pass_raw = $_POST['password']; 
    $jurusan  = mysqli_real_escape_string($koneksi, $_POST['jurusan']);
    $angkatan = mysqli_real_escape_string($koneksi, $_POST['angkatan']);

    // --- HASHING PASSWORD ---
    // Menggunakan BCRYPT (default PHP saat ini)
    $password_hashed = password_hash($pass_raw, PASSWORD_DEFAULT);

    // Simpan ke tabel USERS
    $q_user = "INSERT INTO users (username, password, role) VALUES ('$nama', '$password_hashed', 'user')";
    
    if (mysqli_query($koneksi, $q_user)) {
        // Simpan ke tabel ALUMNI
        $q_alumni = "INSERT INTO alumni (nama, jurusan, angkatan) 
                    VALUES ('$nama', '$jurusan', '$angkatan')";
        
        if (mysqli_query($koneksi, $q_alumni)) {
            $message = "Registrasi Berhasil! Password telah diamankan.";
            $status = "success";
        } else {
            $message = "Gagal simpan data alumni: " . mysqli_error($koneksi);
            $status = "error";
        }
    } else {
        $message = "Gagal simpan data user: " . mysqli_error($koneksi);
        $status = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Alumni</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body class="bg-[#f4f1ea] min-h-screen flex items-center justify-center p-6" style="font-family: 'Poppins', sans-serif;">
    
    <div class="bg-white w-full max-w-[450px] p-8 rounded-2xl shadow-2xl border-t-8 border-amber-700">
        <h2 class="text-2xl font-bold text-center text-[#2c3e50] mb-6">Daftar Alumni</h2>

        <?php if ($message != ""): ?>
            <div class="mb-4 p-3 rounded text-sm <?= $status == 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>">
                <?= $message ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-xs font-semibold uppercase text-gray-500 mb-1">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" placeholder="Contoh: Budi Santoso" required 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase text-gray-500 mb-1">Password</label>
                <input type="password" name="password" placeholder="••••••••" required 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 outline-none">
            </div>
            
            <div>
                <label class="block text-xs font-semibold uppercase text-gray-500 mb-1">Jurusan</label>
                <select name="jurusan" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 outline-none bg-white">
                    <option value="">Pilih Jurusan</option>
                    <option value="Rekayasa Perangkat Lunak">Rekayasa Perangkat Lunak</option>
                    <option value="Animasi">Animasi</option>
                    <option value="Teknik Komputer dan Jaringan">Teknik Komputer dan Jaringan</option>
                    <option value="TJAT">TJAT</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase text-gray-500 mb-1">Angkatan</label>
                <input type="number" name="angkatan" placeholder="2024" required 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 outline-none">
            </div>

            <button type="submit" name="register" 
                class="w-full bg-[#2c3e50] hover:bg-amber-800 text-white py-3 rounded-lg font-bold transition duration-300">
                Daftar Sekarang
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            Sudah punya akun? <a href="login.php" class="text-amber-700 font-semibold hover:underline">Kembali ke Login</a>
        </p>
    </div>

</body>
</html>