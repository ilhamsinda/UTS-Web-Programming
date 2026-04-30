<?php
include 'konek.php';
if(isset($_POST['simpan'])){
    mysqli_query($conn,"INSERT INTO kategori(nama_kategori) VALUES('$_POST[nama]')");
    header("location:kategori.php");
}
if(isset($_GET['hapus'])){
    mysqli_query($conn,"DELETE FROM kategori WHERE id='$_GET[hapus]'");
    header("location:kategori.php");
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

    <aside class="fixed h-screen w-64 bg-slate-900 shadow-xl p-4">
        <div class="p-4 mb-6 border-b border-slate-800">
            <h1 class="text-2xl font-black text-emerald-400">CMS Blog</h1>
        </div>
        <nav class="space-y-2">
            <a href="index.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-slate-800">
                <span class="material-symbols-outlined">dashboard</span> Dashboard
            </a>
            <a href="penulis.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-slate-800">
                <span class="material-symbols-outlined">group</span> Penulis
            </a>
            <a href="artikel.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-slate-800">
                <span class="material-symbols-outlined">article</span> Artikel
            </a>
            <a href="kategori.php" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-emerald-500 text-white font-bold shadow-lg shadow-emerald-900/20">
                <span class="material-symbols-outlined">category</span> Kategori
            </a>
        </nav>
    </aside>

    <main class="ml-64 w-full p-8">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-2xl font-bold mb-8 text-slate-700">Topik & Kategori</h2>
            
            <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-200">
                <form method="post" class="flex gap-4 mb-10">
                    <input type="text" name="nama" placeholder="Tambah kategori baru..." class="flex-1 bg-slate-100 border-0 rounded-2xl p-4 focus:ring-2 focus:ring-emerald-400 outline-none" required>
                    <button name="simpan" class="bg-emerald-600 text-white px-8 rounded-2xl font-bold hover:bg-emerald-700 shadow-lg shadow-emerald-100">Tambah</button>
                </form>

                <div class="grid sm:grid-cols-2 gap-4">
                    <?php
                    $data=mysqli_query($conn,"SELECT * FROM kategori");
                    while($d=mysqli_fetch_array($data)){
                    ?>
                    <div class="flex justify-between items-center p-5 bg-slate-50 rounded-2xl border border-slate-100 hover:border-emerald-300 transition-all group">
                        <span class="font-bold text-slate-600 group-hover:text-emerald-600"><?= $d['nama_kategori'] ?></span>
                        <a href="?hapus=<?= $d['id'] ?>" onclick="return confirm('Hapus?')" class="text-slate-300 hover:text-red-500 transition-colors">
                            <span class="material-symbols-outlined">close</span>
                        </a>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </main>
</body>
</html>