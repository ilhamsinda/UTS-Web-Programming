<?php
include 'konek.php';
if(isset($_POST['simpan'])){
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi   = mysqli_real_escape_string($conn, $_POST['isi']);
    mysqli_query($conn,"INSERT INTO artikel (judul,isi,id_penulis,id_kategori) VALUES ('$judul','$isi','$_POST[penulis]','$_POST[kategori]')");
    header("location:artikel.php");
}
if(isset($_GET['hapus'])){
    mysqli_query($conn,"DELETE FROM artikel WHERE id='$_GET[hapus]'");
    header("location:artikel.php");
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
            <a href="artikel.php" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-emerald-500 text-white font-bold shadow-lg shadow-emerald-900/20">
                <span class="material-symbols-outlined">article</span> Artikel
            </a>
            <a href="kategori.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-slate-800">
                <span class="material-symbols-outlined">category</span> Kategori
            </a>
        </nav>
    </aside>

    <main class="ml-64 w-full p-8">
        <div class="max-w-6xl mx-auto">
            <h2 class="text-2xl font-bold mb-8 text-slate-700">Konten Artikel</h2>
            
            <div class="grid lg:grid-cols-3 gap-8">
                <!-- Form -->
                <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-200 h-fit">
                    <form method="post" class="space-y-4">
                        <input type="text" name="judul" placeholder="Judul" class="w-full bg-slate-100 border-0 rounded-2xl p-4 outline-none focus:ring-2 focus:ring-emerald-400" required>
                        <textarea name="isi" placeholder="Isi..." rows="4" class="w-full bg-slate-100 border-0 rounded-2xl p-4 outline-none focus:ring-2 focus:ring-emerald-400" required></textarea>
                        <select name="penulis" class="w-full bg-slate-100 border-0 rounded-2xl p-4 outline-none">
                            <?php $p=mysqli_query($conn,"SELECT * FROM penulis"); while($x=mysqli_fetch_array($p)) echo "<option value='$x[id]'>$x[nama_penulis]</option>"; ?>
                        </select>
                        <select name="kategori" class="w-full bg-slate-100 border-0 rounded-2xl p-4 outline-none">
                            <?php $k=mysqli_query($conn,"SELECT * FROM kategori"); while($x=mysqli_fetch_array($k)) echo "<option value='$x[id]'>$x[nama_kategori]</option>"; ?>
                        </select>
                        <button name="simpan" class="w-full bg-emerald-600 text-white font-bold py-4 rounded-2xl hover:bg-emerald-700 transition-all shadow-lg shadow-emerald-100">Publikasi</button>
                    </form>
                </div>

                <!-- Tabel -->
                <div class="lg:col-span-2 bg-white rounded-[2rem] shadow-sm border border-slate-200 overflow-hidden">
                    <table class="w-full">
                        <thead class="bg-slate-50 border-b border-slate-100">
                            <tr class="text-left text-xs uppercase tracking-widest text-slate-400 font-black">
                                <th class="p-5">Judul</th>
                                <th class="p-5">Info</th>
                                <th class="p-5 text-right">Hapus</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <?php
                            $data=mysqli_query($conn,"SELECT a.*, p.nama_penulis, k.nama_kategori FROM artikel a LEFT JOIN penulis p ON a.id_penulis=p.id LEFT JOIN kategori k ON a.id_kategori=k.id ORDER BY a.id DESC");
                            while($d=mysqli_fetch_array($data)){
                            ?>
                            <tr class="hover:bg-emerald-50/30 transition-colors group">
                                <td class="p-5 font-bold text-slate-700 group-hover:text-emerald-600 transition-colors"><?= $d['judul'] ?></td>
                                <td class="p-5">
                                    <div class="text-[10px] font-black text-emerald-600 uppercase"><?= $d['nama_kategori'] ?? 'N/A' ?></div>
                                    <div class="text-xs text-slate-400"><?= $d['nama_penulis'] ?? 'N/A' ?></div>
                                </td>
                                <td class="p-5 text-right">
                                    <a href="?hapus=<?= $d['id'] ?>" onclick="return confirm('Hapus?')" class="text-red-400">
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