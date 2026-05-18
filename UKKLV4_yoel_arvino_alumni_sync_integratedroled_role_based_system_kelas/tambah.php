<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Logika penentuan redirect agar admin & superadmin ke halaman yang sama
if ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'superadmin') {
    $dashboard_tujuan = "dashboard_superadmin.php";
} else {
    $dashboard_tujuan = "dashboard_user.php";
}

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $angkatan = $_POST['angkatan'];
    $jurusan = $_POST['jurusan'];

    mysqli_query($koneksi, "INSERT INTO alumni VALUES ('', '$nama', '$angkatan', '$jurusan')");

    // Redirect sesuai variabel yang sudah ditentukan di atas
    header("Location: " . $dashboard_tujuan);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Alumni | Perpustakaan Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Poppins', sans-serif; }
        h2 { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-[#f4f1ea] min-h-screen flex items-center justify-center p-6">

    <div class="absolute top-0 left-0 w-full h-32 bg-[#2c3e50] shadow-lg"></div>

    <div class="relative bg-white w-full max-w-md p-8 rounded-2xl shadow-2xl border-t-8 border-[#8b4513]">
        <div class="text-center mb-8">
            <div class="inline-block p-3 bg-amber-100 rounded-full mb-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-[#8b4513]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
            <h2 class="text-3xl text-[#2c3e50]">Tambah Data</h2>
            <p class="text-gray-500 text-sm">Registrasi Data Alumni Perpustakaan</p>
        </div>

        <form method="POST" class="space-y-5">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="nama" required
                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition-all placeholder-gray-400"
                    placeholder="Masukkan nama alumni...">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Angkatan</label>
                <input type="number" name="angkatan" required
                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition-all"
                    placeholder="Contoh: 2024">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Jurusan</label>
                <select name="jurusan" required
                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition-all bg-white text-gray-700">
                    <option value="" disabled selected>Pilih Jurusan</option>
                    <option value="Rekayasa Perangkat Lunak">Rekayasa Perangkat Lunak</option>
                    <option value="Teknik Komputer Jaringan">Teknik Komputer Jaringan</option>
                    <option value="Multimedia">Animasi</option>
                    <option value="Multimedia">Teknik Jaringan Akses Telekomunikasi</option>
                </select>
            </div>

            <div class="flex items-center justify-between gap-4 pt-4">
                <a href="<?= $dashboard_tujuan ?>" 
                    class="flex-1 text-center py-3 text-gray-600 font-medium hover:text-[#8b4513] transition-colors">
                    Batal
                </a>
                <button type="submit" name="submit"
                    class="flex-[2] bg-[#8b4513] hover:bg-[#6d360f] text-white font-bold py-3 px-6 rounded-lg shadow-lg transform hover:-translate-y-1 transition-all">
                    Simpan Data
                </button>
            </div>
        </form>
    </div>

</body>
</html>