<?php
include 'konek.php';
if(isset($_POST['simpan'])){
    mysqli_query($conn,"INSERT INTO penulis(nama_penulis,email) VALUES('$_POST[nama]','$_POST[email]')");
    header("location:penulis.php");
}
if(isset($_GET['hapus'])){
    mysqli_query($conn,"DELETE FROM penulis WHERE id='$_GET[hapus]'");
    header("location:penulis.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800 flex">

    <!-- Sidebar tetap Dark -->
    <aside class="fixed h-screen w-64 bg-slate-900 shadow-xl p-4">
        <div class="p-4 mb-6 border-b border-slate-800">
            <h1 class="text-2xl font-black text-emerald-400">CMS Blog</h1>
        </div>
        <nav class="space-y-2">
            <a href="index.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-slate-800">
                <span class="material-symbols-outlined">dashboard</span> Dashboard
            </a>
            <a href="penulis.php" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-emerald-500 text-white font-bold shadow-lg shadow-emerald-900/20">
                <span class="material-symbols-outlined">group</span> Penulis
            </a>
            <a href="artikel.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-slate-800">
                <span class="material-symbols-outlined">article</span> Artikel
            </a>
            <a href="kategori.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-slate-800">
                <span class="material-symbols-outlined">category</span> Kategori
            </a>
        </nav>
    </aside>

    <main class="ml-64 w-full p-8">
        <div class="max-w-5xl mx-auto">
            <h2 class="text-2xl font-bold mb-8 text-slate-700">Manajemen Penulis</h2>
            
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Form -->
                <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-200 h-fit">
                    <form method="post" class="space-y-4">
                        <input type="text" name="nama" placeholder="Nama Penulis" class="w-full bg-slate-100 border-0 rounded-2xl p-4 outline-none focus:ring-2 focus:ring-emerald-400" required>
                        <input type="email" name="email" placeholder="Email" class="w-full bg-slate-100 border-0 rounded-2xl p-4 outline-none focus:ring-2 focus:ring-emerald-400" required>
                        <button name="simpan" class="w-full bg-emerald-600 text-white font-bold py-4 rounded-2xl hover:bg-emerald-700 transition-all shadow-lg shadow-emerald-100">Simpan Data</button>
                    </form>
                </div>

                <!-- Tabel -->
                <div class="md:col-span-2 bg-white rounded-[2rem] shadow-sm border border-slate-200 overflow-hidden">
                    <table class="w-full">
                        <thead class="bg-slate-50 border-b border-slate-100">
                            <tr class="text-left text-xs uppercase tracking-widest text-slate-400 font-black">
                                <th class="p-5">Profil</th>
                                <th class="p-5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <?php
                            $data=mysqli_query($conn,"SELECT * FROM penulis ORDER BY id DESC");
                            while($d=mysqli_fetch_array($data)){
                            ?>
                            <tr class="hover:bg-emerald-50/30 transition-colors">
                                <td class="p-5">
                                    <div class="font-bold text-slate-700"><?= $d['nama_penulis'] ?></div>
                                    <div class="text-xs text-slate-400"><?= $d['email'] ?></div>
                                </td>
                                <td class="p-5 text-right">
                                    <a href="?hapus=<?= $d['id'] ?>" onclick="return confirm('Hapus?')" class="text-red-400 hover:text-red-600">
                                        <span class="material-symbols-outlined">delete</span>
                                    </a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</body>
</html>