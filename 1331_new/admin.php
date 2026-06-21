<?php
session_start();
include 'koneksi.php';


if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}


$data = mysqli_query($conn, "SELECT * FROM resep");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - CookBook </title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased">

    <nav class="bg-white border-b border-gray-200 p-4 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="bg-red-500 p-2 rounded-xl text-white flex items-center justify-center w-9 h-9 shadow-md shadow-red-500/20">
                    <i class="fas fa-lock text-sm"></i>
                </div>
                <h1 class="text-xl font-black tracking-tight text-gray-900">Admin<span class="text-red-500 font-medium">Dashboard</span></h1>
            </div>
            <div class="flex items-center gap-4 text-sm">
                <span class="font-bold text-gray-600 bg-gray-100 px-3 py-1 rounded-full">
                    <i class="fas fa-user-shield mr-1 text-red-500"></i> <?= htmlspecialchars($_SESSION['username']); ?>
                </span>
                <a href="index.php" class="text-gray-500 hover:text-orange-500 font-semibold transition">
                    <i class="fas fa-eye mr-1"></i> Lihat Web
                </a>
                <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl font-bold transition">
                    Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-6 py-10">
        
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
            <div>
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Manajemen Resep Masakan</h2>
                <p class="text-sm text-gray-400 mt-1">Kelola data menu katalog, tambah resep baru, edit, atau hapus data dari sistem.</p>
            </div>
            <a href="tambah.php" class="bg-gradient-to-r from-orange-500 to-red-500 hover:from-orange-600 hover:to-red-600 text-white font-black text-sm px-5 py-3 rounded-2xl shadow-lg shadow-orange-500/10 hover:shadow-orange-500/20 transition duration-200 flex items-center gap-2">
                <i class="fas fa-plus"></i> Tambah Resep Baru
            </a>
        </div>

        <div class="bg-white rounded-3xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50/70 border-b border-gray-200 text-gray-400 text-[11px] font-black uppercase tracking-wider">
                            <th class="py-4 px-6 text-center w-16">No</th>
                            <th class="py-4 px-6 w-24">Foto</th>
                            <th class="py-4 px-6">Nama Resep</th>
                            <th class="py-4 px-6">Kategori</th>
                            <th class="py-4 px-6">Link YouTube</th>
                            <th class="py-4 px-6 text-center w-36">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm font-medium text-gray-700">
                        <?php if (mysqli_num_rows($data) == 0): ?>
                            <tr>
                                <td colspan="6" class="text-center py-12 text-gray-400 italic bg-gray-50/30">
                                    <i class="fas fa-folder-open text-2xl mb-2 text-gray-300 block"></i> Belum ada data resep di database.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php 
                            $no = 1;
                            while($row = mysqli_fetch_assoc($data)): 
                            ?>
                            <tr class="hover:bg-gray-50/50 transition duration-150">
                                <td class="py-4 px-6 text-center font-bold text-gray-400"><?= $no++; ?></td>
                                <td class="py-4 px-6">
                                    <div class="w-12 h-12 rounded-xl overflow-hidden bg-gray-100 border border-gray-200 shadow-inner">
                                        <img src="assets/<?= !empty($row['gambar']) ? $row['gambar'] : 'default.jpg' ?>" 
                                             class="w-full h-full object-cover" 
                                             onerror="this.src='https://placehold.co/100x100?text=Food'">
                                    </div>
                                </td>
                                <td class="py-4 px-6 font-extrabold text-gray-900"><?= htmlspecialchars($row['nama_resep']); ?></td>
                                <td class="py-4 px-6">
                                    <span class="bg-orange-50 text-orange-600 text-[10px] font-black px-2.5 py-1 rounded-lg uppercase tracking-wider">
                                        <?= htmlspecialchars($row['kategori']); ?>
                                    </span>
                                </td>
                                <td class="py-4 px-6">
                                    <?php if(!empty($row['video_youtube'])): ?>
                                        <a href="<?= htmlspecialchars($row['video_youtube']); ?>" target="_blank" class="text-red-500 hover:text-red-600 font-bold flex items-center gap-1 text-xs">
                                            <i class="fab fa-youtube text-base"></i> Tonton Video
                                        </a>
                                    <?php else: ?>
                                        <span class="text-gray-400 text-xs italic">Tidak ada video</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="flex justify-center items-center gap-2">
                                        <a href="edit.php?id=<?= $row['id']; ?>" class="w-9 h-9 flex items-center justify-center bg-yellow-50 hover:bg-yellow-500 text-yellow-600 hover:text-white border border-yellow-200 rounded-xl transition duration-150" title="Edit Data">
                                            <i class="fas fa-edit text-xs"></i>
                                        </a>
                                        <a href="hapus.php?id=<?= $row['id']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus resep ini?')" class="w-9 h-9 flex items-center justify-center bg-red-50 hover:bg-red-500 text-red-500 hover:text-white border border-red-200 rounded-xl transition duration-150" title="Hapus Data">
                                            <i class="fas fa-trash-alt text-xs"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <footer class="bg-white border-t border-gray-200 py-6 text-center text-xs text-gray-400 font-medium mt-12">
        <p>&copy; 2026 CookBook Admin Panel CopyRight Rey & Merin.</p>
    </footer>

</body>
</html>