<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$role = $_SESSION['role'];

if ($role != 'admin' && $role != 'superadmin') {
    header("Location: dashboard_user.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard <?= ucfirst($role) ?> | Perpustakaan Alumni</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        .font-serif {
            font-family: 'Playfair Display', serif;
        }
    </style>
</head>

<body class="bg-[#f4f1ea] min-h-screen">

    <!-- NAVBAR -->
    <nav class="bg-[#2c3e50] text-white shadow-xl px-8 py-4 flex justify-between items-center border-b-4 border-[#8b4513]">

        <div class="flex items-center gap-3">

            <svg xmlns="http://www.w3.org/2000/svg"
                 class="h-8 w-8 text-amber-400"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />

            </svg>

            <h1 class="font-serif text-2xl tracking-wide">
                Arsip Alumni v.1
            </h1>

        </div>

        <div class="flex items-center gap-6">

            <div class="text-right">

                <p class="text-xs text-gray-400 uppercase tracking-widest">
                    Akses Level
                </p>

                <p class="font-bold text-amber-200">
                    <?= htmlspecialchars($role) ?>
                </p>

            </div>

            <a href="logout.php"
               class="bg-red-900 hover:bg-red-700 px-4 py-2 rounded-lg text-sm font-semibold transition-all">

               Logout

            </a>

        </div>

    </nav>

    <!-- MAIN -->
    <main class="max-w-6xl mx-auto mt-10 p-6">

        <!-- HEADER -->
        <div class="flex flex-col md:flex-row justify-between items-end mb-8 border-b-2 border-gray-300 pb-6">

            <div>

                <h2 class="font-serif text-4xl text-[#2c3e50]">
                    Manajemen Data
                </h2>

                <p class="text-gray-600 mt-2">
                    Selamat datang kembali, Pengelola Perpustakaan.
                </p>

                <?php if ($role == 'superadmin') { ?>

                    <div class="mt-4 inline-flex items-center bg-red-100 border border-red-200 text-red-700 px-4 py-1.5 rounded-full text-sm font-bold animate-pulse">

                        <span class="w-2 h-2 bg-red-600 rounded-full mr-2"></span>

                        MODE SUPERADMIN AKTIF 🔥

                    </div>

                <?php } ?>

            </div>

            <a href="tambah.php"
               class="mt-4 md:mt-0 bg-[#8b4513] hover:bg-[#6d360f] text-white px-6 py-3 rounded-xl font-bold shadow-lg flex items-center gap-2 transition-all transform hover:-translate-y-1">

                <span class="text-xl">+</span>

                Tambah Alumni Baru

            </a>

        </div>

        <!-- SEARCH -->
        <div class="mb-6">

            <form method="GET" class="flex gap-3">

                <input
                    type="text"
                    name="search"
                    placeholder="Cari nama alumni..."
                    value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>"
                    class="w-full px-5 py-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-amber-700"
                >

                <!-- BUTTON SEARCH -->
                <button
                    type="submit"
                    class="bg-[#2c3e50] hover:bg-[#1f2d3a] text-white px-6 rounded-xl font-semibold transition-all">

                    Search

                </button>

                <!-- BUTTON REFRESH -->
                <a
                    href="dashboard_superadmin.php"
                    class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl font-semibold transition-all flex items-center">

                    Refresh

                </a>

            </form>

        </div>

        <!-- TABLE -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-200">

            <table class="w-full text-left border-collapse">

                <thead>

                    <tr class="bg-[#f8f9fa] text-[#2c3e50] border-b-2 border-gray-100 text-sm uppercase tracking-wider">

                        <th class="px-6 py-4 font-bold">No</th>

                        <th class="px-6 py-4 font-bold">Nama Lengkap</th>

                        <th class="px-6 py-4 font-bold">Angkatan</th>

                        <th class="px-6 py-4 font-bold">Jurusan</th>

                        <th class="px-6 py-4 font-bold text-center">Aksi</th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-gray-100">

                    <?php

                    $no = 1;

                    if (isset($_GET['search']) && $_GET['search'] != '') {

                        $search = mysqli_real_escape_string($koneksi, $_GET['search']);

                        $data = mysqli_query(
                            $koneksi,
                            "SELECT * FROM alumni WHERE nama LIKE '%$search%'"
                        );

                    } else {

                        $data = mysqli_query(
                            $koneksi,
                            "SELECT * FROM alumni"
                        );

                    }

                    while ($d = mysqli_fetch_assoc($data)) {

                    ?>

                    <tr class="hover:bg-amber-50 transition-colors">

                        <td class="px-6 py-4 text-gray-500 font-medium">
                            <?= $no++ ?>
                        </td>

                        <td class="px-6 py-4 font-semibold text-gray-800">
                            <?= htmlspecialchars($d['nama']) ?>
                        </td>

                        <td class="px-6 py-4 text-gray-600">

                            <span class="bg-gray-100 px-3 py-1 rounded-full text-xs font-bold">

                                <?= htmlspecialchars($d['angkatan']) ?>

                            </span>

                        </td>

                        <td class="px-6 py-4 text-gray-600 italic">
                            <?= htmlspecialchars($d['jurusan']) ?>
                        </td>

                        <td class="px-6 py-4">

                            <div class="flex justify-center items-center gap-3">

                                <!-- EDIT -->
                                <a href="edit.php?id=<?= $d['id_alumni'] ?>"
                                   class="text-blue-600 hover:text-blue-800 font-semibold text-sm underline decoration-2 underline-offset-4">

                                   Edit

                                </a>

                                <?php if ($role == 'superadmin') { ?>

                                    <span class="text-gray-300">|</span>

                                    <!-- DELETE -->
                                    <a href="delete.php?id=<?= $d['id_alumni'] ?>"
                                       onclick="return confirm('Apakah anda yakin ingin menghapus data alumni ini?')"
                                       class="bg-red-50 text-red-600 hover:bg-red-600 hover:text-white px-3 py-1 rounded-md text-xs font-bold transition-all">

                                       Hapus

                                    </a>

                                <?php } ?>

                            </div>

                        </td>

                    </tr>

                    <?php } ?>

                </tbody>

            </table>

            <!-- DATA KOSONG -->
            <?php if (mysqli_num_rows($data) == 0) { ?>

                <div class="p-10 text-center text-gray-400 italic">

                    Data alumni tidak ditemukan.

                </div>

            <?php } ?>

        </div>

    </main>

</body>
</html>