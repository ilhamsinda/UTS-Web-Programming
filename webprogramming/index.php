<?php
include 'konek.php';

// Ambil jumlah data
$res_penulis  = mysqli_query($conn, "SELECT * FROM penulis");
$jml_penulis  = ($res_penulis) ? mysqli_num_rows($res_penulis) : 0;

$res_artikel  = mysqli_query($conn, "SELECT * FROM artikel");
$jml_artikel  = ($res_artikel) ? mysqli_num_rows($res_artikel) : 0;

$res_kategori = mysqli_query($conn, "SELECT * FROM kategori");
$jml_kategori = ($res_kategori) ? mysqli_num_rows($res_kategori) : 0;

// Query Artikel
$query_artikel = "SELECT a.judul, p.nama_penulis, k.nama_kategori 
                  FROM artikel a 
                  LEFT JOIN penulis p ON a.id_penulis = p.id 
                  LEFT JOIN kategori k ON a.id_kategori = k.id 
                  ORDER BY a.id DESC 
                  LIMIT 5";

$artikel_terbaru = mysqli_query($conn, $query_artikel);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard CMS Blog</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .material-symbols-outlined { font-size:22px; }
    </style>
</head>
<!-- Warna background utama diganti ke slate yang lebih bersih -->
<body class="bg-slate-50 text-slate-800">

<!-- Sidebar: Warna brand diganti ke Emerald & Slate 900 -->
<aside class="fixed left-0 top-0 h-screen w-64 bg-slate-900 shadow-xl z-50">
    <div class="p-6 border-b border-slate-800">
        <h1 class="text-2xl font-black text-emerald-400 tracking-tight">CMS Blog</h1>
        <p class="text-xs text-slate-400 uppercase tracking-widest mt-1">Management</p>
    </div>
    <nav class="p-4 space-y-2">
        <a href="index.php" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-emerald-500 text-white font-semibold shadow-lg shadow-emerald-900/20">
            <span class="material-symbols-outlined">dashboard</span> Dashboard
        </a>
        <a href="penulis.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-slate-800 hover:text-emerald-400 transition-all">
            <span class="material-symbols-outlined">group</span> Penulis
        </a>
        <a href="artikel.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-slate-800 hover:text-emerald-400 transition-all">
            <span class="material-symbols-outlined">article</span> Artikel
        </a>
        <a href="kategori.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-slate-800 hover:text-emerald-400 transition-all">
            <span class="material-symbols-outlined">category</span> Kategori
        </a>
    </nav>
</aside>

<main class="ml-64 min-h-screen">
    <header class="bg-white border-b border-slate-200 px-8 py-5 flex justify-between items-center">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Sistem Manajemen Blog</h2>
            <p class="text-sm text-slate-400 font-medium">Ringkasan Aktivitas</p>
        </div>
        <div class="text-sm font-bold bg-emerald-50 text-emerald-700 px-5 py-2 rounded-full border border-emerald-100">
            <?= date('d M Y') ?>
        </div>
    </header>

    <div class="p-8">
        <!-- Banner: Gradasi Emerald ke Teal -->
        <section class="bg-gradient-to-br from-emerald-600 to-teal-700 text-white rounded-[2rem] p-10 shadow-2xl shadow-emerald-200 mb-10 relative overflow-hidden">
            <div class="relative z-10">
                <h1 class="text-3xl font-extrabold mb-2">Selamat Datang 👋</h1>
                <p class="text-emerald-100 max-w-2xl font-medium">
                    Pantau performa blog Anda hari ini. Kelola data penulis dan artikel dengan lebih efisien.
                </p>
            </div>
            <!-- Dekorasi lingkaran abstrak -->
            <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-3xl"></div>
        </section>

        <section class="grid md:grid-cols-3 gap-8 mb-10">
            <!-- Card Penulis -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-8 hover:shadow-md transition-shadow">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-bold text-slate-500 uppercase text-xs tracking-wider">Total Penulis</h3>
                    <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center">
                        <span class="material-symbols-outlined text-blue-600">group</span>
                    </div>
                </div>
                <div class="text-4xl font-black text-slate-800"><?= $jml_penulis ?></div>
                <a href="penulis.php" class="text-sm font-bold text-blue-600 mt-6 inline-flex items-center gap-1 hover:gap-2 transition-all">Kelola Data <span class="text-lg">→</span></a>
            </div>

            <!-- Card Artikel -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-8 hover:shadow-md transition-shadow">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-bold text-slate-500 uppercase text-xs tracking-wider">Total Artikel</h3>
                    <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center">
                        <span class="material-symbols-outlined text-emerald-600">article</span>
                    </div>
                </div>
                <div class="text-4xl font-black text-slate-800"><?= $jml_artikel ?></div>
                <a href="artikel.php" class="text-sm font-bold text-emerald-600 mt-6 inline-flex items-center gap-1 hover:gap-2 transition-all">Kelola Data <span class="text-lg">→</span></a>
            </div>

            <!-- Card Kategori -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-8 hover:shadow-md transition-shadow">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-bold text-slate-500 uppercase text-xs tracking-wider">Total Kategori</h3>
                    <div class="w-10 h-10 bg-amber-50 rounded-xl flex items-center justify-center">
                        <span class="material-symbols-outlined text-amber-600">category</span>
                    </div>
                </div>
                <div class="text-4xl font-black text-slate-800"><?= $jml_kategori ?></div>
                <a href="kategori.php" class="text-sm font-bold text-amber-600 mt-6 inline-flex items-center gap-1 hover:gap-2 transition-all">Kelola Data <span class="text-lg">→</span></a>
            </div>
        </section>

        <section class="bg-white rounded-[2rem] shadow-sm border border-slate-100 p-8">
            <div class="flex justify-between items-center mb-8">
                <h3 class="text-xl font-bold text-slate-800">Artikel Terbaru</h3>
                <a href="artikel.php" class="bg-slate-100 hover:bg-slate-200 text-slate-600 px-5 py-2 rounded-xl text-sm font-bold transition-colors">Lihat Semua</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="text-left text-slate-400 text-xs uppercase tracking-widest border-b border-slate-100">
                            <th class="pb-4 pl-4 font-black">Judul</th>
                            <th class="pb-4 font-black">Penulis</th>
                            <th class="pb-4 font-black">Kategori</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                    <?php 
                    if ($artikel_terbaru && mysqli_num_rows($artikel_terbaru) > 0) {
                        while($row = mysqli_fetch_array($artikel_terbaru)) { 
                    ?>
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="py-4 pl-4">
                                <span class="font-bold text-slate-700 group-hover:text-emerald-600 transition-colors"><?= htmlspecialchars($row['judul']); ?></span>
                            </td>
                            <td class="py-4 font-medium text-slate-500"><?= htmlspecialchars($row['nama_penulis'] ?? 'N/A'); ?></td>
                            <td class="py-4">
                                <span class="bg-slate-100 text-slate-600 px-3 py-1 rounded-lg text-xs font-bold uppercase tracking-tighter">
                                    <?= htmlspecialchars($row['nama_kategori'] ?? 'N/A'); ?>
                                </span>
                            </td>
                        </tr>
                    <?php 
                        } 
                    } else { ?>
                        <tr>
                            <td colspan="3" class="py-10 text-center text-slate-400 italic">
                                Belum ada artikel tersedia.
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</main>
</body>
</html>