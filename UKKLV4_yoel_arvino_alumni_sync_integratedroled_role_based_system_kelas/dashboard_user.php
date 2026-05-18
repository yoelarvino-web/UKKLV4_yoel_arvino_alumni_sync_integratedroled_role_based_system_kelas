<?php
session_start();
include 'koneksi.php';

// Proteksi Halaman
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Cek jika bukan user, lempar ke dashboard admin
if ($_SESSION['role'] != 'user') {
    header("Location: dashboard_superadmin.php");
    exit;
}

// Ambil jumlah total alumni secara efisien
$query_count = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM alumni");
$row_count = mysqli_fetch_assoc($query_count);
$total_alumni = $row_count['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User | Arsip Alumni v.1</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-[#f4f1ea] min-h-screen">

    <nav class="bg-[#2c3e50] text-white shadow-xl px-8 py-4 flex justify-between items-center border-b-4 border-[#8b4513]">
        <div class="flex items-center gap-3">
            <div class="text-amber-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
            <h1 class="font-serif text-2xl tracking-wide">Arsip Alumni v.1</h1>
        </div>
        
        <div class="flex items-center gap-6">
            <div class="hidden md:block text-right border-r border-gray-500 pr-6">
                <p class="text-[10px] text-gray-400 uppercase tracking-[0.2em]">Akses Level</p>
                <p class="font-semibold text-amber-100 italic">User</p>
            </div>
            <a href="logout.php" class="bg-red-900 hover:bg-red-700 px-5 py-2 rounded-lg text-sm font-bold transition-all shadow-lg border border-red-800">
                Logout
            </a>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto mt-12 p-6">
        
        <div class="mb-10 text-center md:text-left border-l-8 border-[#8b4513] pl-6">
            <h2 class="font-serif text-4xl text-[#2c3e50]">Daftar Rekan Alumni</h2>
            <p class="text-gray-500 mt-3 italic">Menampilkan seluruh koleksi data alumni yang terdaftar secara mandiri.</p>
        </div>

        <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-200">
            <div class="bg-[#fdfcf9] px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Katalog Alumni</span>
                <span class="text-xs text-gray-400">Total: <span class="font-bold text-[#8b4513]"><?= $total_alumni ?></span> Entri</span>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-gray-50 text-[#2c3e50] border-b border-gray-200 text-xs uppercase font-black tracking-tight">
                            <th class="px-8 py-5">No</th>
                            <th class="px-8 py-5">Identitas Alumni</th>
                            <th class="px-8 py-5">Tahun Angkatan</th>
                            <th class="px-8 py-5 text-right">Program Studi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php
                        $no = 1;
                        $data = mysqli_query($koneksi, "SELECT * FROM alumni");
                        
                        if (mysqli_num_rows($data) > 0) {
                            while ($d = mysqli_fetch_array($data)) :
                        ?>
                        <tr class="group hover:bg-[#fcfaf2] transition-colors">
                            <td class="px-8 py-5 text-gray-600 font-medium">
                                <?= $no++ ?>
                            </td>
                            <td class="px-8 py-5">
                                <p class="font-bold text-gray-800 group-hover:text-[#8b4513] transition-colors uppercase">
                                    <?= htmlspecialchars($d['nama_lengkap'] ?? $d['nama']) ?>
                                </p>
                            </td>
                            <td class="px-8 py-5">
                                <span class="bg-amber-100 text-amber-800 px-3 py-1 rounded text-xs font-bold ring-1 ring-amber-200 uppercase">
                                    Lulus <?= htmlspecialchars($d['angkatan']) ?>
                                </span>
                            </td>
                            <td class="px-8 py-5 text-right">
                                <p class="text-gray-600 text-sm font-semibold tracking-wide uppercase">
                                    <?= htmlspecialchars($d['jurusan'] ?? '-') ?>
                                </p>
                            </td>
                        </tr>
                        <?php 
                            endwhile; 
                        } else {
                            echo "<tr><td colspan='4' class='px-8 py-10 text-center text-gray-400 italic font-serif'>Belum ada data koleksi alumni.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-8 text-center text-gray-400 text-xs tracking-widest uppercase">
            &copy; 2026 Arsip Alumni v.1 - Digital Archives
        </div>
    </main>
</body>
</html>