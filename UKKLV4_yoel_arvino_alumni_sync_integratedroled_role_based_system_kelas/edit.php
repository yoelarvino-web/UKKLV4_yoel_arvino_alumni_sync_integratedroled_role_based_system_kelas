<?php
session_start();
include 'koneksi.php';

// Proteksi Halaman
if (!isset($_SESSION['login']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'superadmin')) {
    header("Location: dashboard_user.php");
    exit;
}

// Ambil Data Berdasarkan ID
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM alumni WHERE id_alumni='$id'");
$d = mysqli_fetch_array($data);

// Proses Update
if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $angkatan = $_POST['angkatan'];
    $jurusan = $_POST['jurusan'];

    mysqli_query($koneksi, "UPDATE alumni SET 
        nama='$nama',
        angkatan='$angkatan',
        jurusan='$jurusan'
        WHERE id_alumni='$id'
    ");

    header("Location: dashboard_superadmin.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Alumni - Arsip Alumni</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F3EFE7; }
        .font-serif { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="min-h-screen text-[#2D3436]">

    <nav class="bg-[#2C3E50] text-white px-8 py-4 flex justify-between items-center shadow-lg">
        <div class="flex items-center gap-2">
            <svg class="w-7 h-7 text-yellow-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
            </svg>
            <span class="text-xl font-serif tracking-wide">Arsip Alumni v.1</span>
        </div>
        <div class="flex items-center gap-6">
            <div class="text-right">
                <p class="text-[10px] text-gray-400 uppercase leading-none">Akses Level</p>
                <p class="font-bold text-yellow-500">admin</p>
            </div>
            <a href="dashboard_admin.php" class="bg-[#8E1C1C] hover:bg-red-700 px-4 py-2 rounded text-xs font-bold transition">KEMBALI</a>
        </div>
    </nav>

    <main class="max-w-2xl mx-auto mt-12 p-6">
        <div class="mb-8">
            <h1 class="text-4xl font-serif mb-2">Edit Data</h1>
            <p class="text-gray-600 italic">Silakan perbarui data alumni di bawah ini.</p>
            <div class="h-0.5 bg-gray-300 mt-4 shadow-sm"></div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-8 border border-gray-100">
            <form method="POST" class="space-y-6">
                
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-2 uppercase tracking-widest">Nama Lengkap</label>
                    <input type="text" name="nama" value="<?= htmlspecialchars($d['nama']) ?>" 
                        class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-[#8B4513] focus:border-transparent outline-none transition bg-gray-50 focus:bg-white"
                        required>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-2 uppercase tracking-widest">Angkatan</label>
                    <input type="text" name="angkatan" value="<?= htmlspecialchars($d['angkatan']) ?>" 
                        class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-[#8B4513] focus:border-transparent outline-none transition bg-gray-50 focus:bg-white"
                        required>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-2 uppercase tracking-widest">Jurusan</label>
                    <input type="text" name="jurusan" value="<?= htmlspecialchars($d['jurusan']) ?>" 
                        class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-[#8B4513] focus:border-transparent outline-none transition bg-gray-50 focus:bg-white"
                        required>
                </div>

                <div class="flex justify-end gap-3 pt-6">
                    <button type="submit" name="submit" 
                        class="bg-[#8B4513] hover:bg-[#6D360F] text-white font-bold py-3 px-10 rounded-lg shadow-lg transition-all transform hover:-translate-y-1 active:scale-95">
                        Update
                    </button>
                </div>

            </form>
        </div>
    </main>

</body>
</html>