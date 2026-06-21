<?php
session_start();
include 'koneksi.php';

$db = isset($koneksi) ? $koneksi : (isset($conn) ? $conn : null);

if (!$db) {
    die("<div style='color:red; font-family:sans-serif; padding:20px;'><strong>Error:</strong> Variabel koneksi database tidak ditemukan. Pastikan di file <code>koneksi.php</code> menggunakan nama <code>\$koneksi</code> atau <code>\$conn</code>.</div>");
}
$search = '';
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}
if (!empty($search)) {
    $stmt_search = mysqli_prepare($db, "SELECT * FROM resep WHERE nama_resep LIKE ? OR kategori LIKE ?");
    $search_param = "%" . $search . "%";
    mysqli_stmt_bind_param($stmt_search, "ss", $search_param, $search_param);
    mysqli_stmt_execute($stmt_search);
    $data = mysqli_stmt_get_result($stmt_search);
} else {
    $data = mysqli_query($db, "SELECT * FROM resep");
}
$artikel_query = @mysqli_query($db, "SELECT * FROM articles LIMIT 3");
$banner_images_query = mysqli_query($db, "SELECT gambar, nama_resep FROM resep WHERE gambar IS NOT NULL AND gambar != ''");
$list_gambar_banner = [];
if ($banner_images_query && mysqli_num_rows($banner_images_query) > 0) {
    while ($row_img = mysqli_fetch_assoc($banner_images_query)) {
        $list_gambar_banner[] = [
            'src' => 'assets/' . $row_img['gambar'],
            'alt' => $row_img['nama_resep']
        ];
    }
}
if (empty($list_gambar_banner)) {
    $list_gambar_banner[] = [
        'src' => 'https://placehold.co/400x400?text=Premium+Food+1',
        'alt' => 'Premium Food 1'
    ];
    $list_gambar_banner[] = [
        'src' => 'https://placehold.co/400x400?text=Premium+Food+2',
        'alt' => 'Premium Food 2'
    ];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Premium CookBook</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.2/dist/jspdf.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/html2canvas-pro@1.5.11/dist/html2canvas-pro.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        html { scroll-behavior: smooth; }
        @keyframes slow-spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .animate-slow-spin { animation: slow-spin 20s linear infinite; }
        .fade-transition { transition: opacity 0.8s ease-in-out; }
    </style>
</head>
<body class="bg-[#FDFBF7] text-gray-800 font-sans antialiased">

    <nav class="bg-white/80 backdrop-blur-md border-b border-orange-100/80 p-4 text-gray-900 flex justify-between items-center sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto w-full flex justify-between items-center px-2">
            <div class="flex items-center gap-3 group cursor-pointer" onclick="window.location.href='index.php'">
                <div class="bg-gradient-to-tr from-red-500 to-orange-500 p-2 rounded-2xl text-white flex items-center justify-center w-10 h-10 shadow-md shadow-orange-500/20 group-hover:rotate-12 duration-300">
                    <i class="fas fa-utensils text-base"></i>
                </div>
                <h1 class="text-2xl font-black tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-gray-900 to-orange-600">Cook<span class="text-red-500 font-medium">Book</span></h1>
            </div>
            <div class="flex items-center gap-3 text-sm">
                <div class="hidden lg:flex items-center gap-6 mr-4">
                    <a href="index.php" class="text-[14px] font-medium text-gray-500 hover:text-orange-500 transition duration-200 relative group">Beranda<span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-orange-500 transition-all duration-300 group-hover:w-full"></span></a>
                    <a href="#resep" class="text-[14px] font-medium text-gray-500 hover:text-orange-500 transition duration-200 relative group">Kumpulan Resep<span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-orange-500 transition-all duration-300 group-hover:w-full"></span></a>
                    <a href="#artikel" class="text-[14px] font-medium text-gray-500 hover:text-orange-500 transition duration-200 relative group">Artikel<span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-orange-500 transition-all duration-300 group-hover:w-full"></span></a>
                    <a href="#tentang" class="text-[14px] font-medium text-gray-500 hover:text-orange-500 transition duration-200 relative group">Tentang Kami<span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-orange-500 transition-all duration-300 group-hover:w-full"></span></a>
                </div>
                <?php if(isset($_SESSION['login'])): ?>
                    <span class="font-semibold text-gray-600">Halo, <?= htmlspecialchars($_SESSION['username']); ?></span>
                    <?php if(isset($_SESSION['role'])): ?>
                    <span class="bg-orange-100 text-orange-600 px-3 py-1 rounded-full font-bold"><?= strtoupper($_SESSION['role']); ?></span>
                    <?php endif; ?>
                    <?php if($_SESSION['role'] == 'admin'): ?>
                    <a href="admin.php" class="bg-gray-900 text-white hover:bg-gray-800 px-5 py-2.5 rounded-2xl font-bold transition"><i class="fas fa-gauge-high mr-1"></i> Dashboard Admin</a>
                    <a href="tambah.php" class="border border-orange-200 text-orange-600 hover:bg-orange-50 px-5 py-2.5 rounded-2xl font-bold transition"><i class="fas fa-plus mr-1"></i> Resep Baru</a>
                    <?php endif; ?>
                    <a href="logout.php" class="bg-red-500 text-white px-5 py-2.5 rounded-2xl font-bold hover:bg-red-600 transition">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="border border-orange-200 text-orange-600 hover:bg-orange-50 px-5 py-2.5 rounded-2xl font-bold">Login</a>
                    <a href="register.php" class="bg-gradient-to-r from-red-500 to-orange-500 text-white px-5 py-2.5 rounded-2xl font-black">Daftar Akun</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div id="beranda" class="max-w-7xl mx-auto px-6 mt-4 relative">
        <div class="bg-gradient-to-br from-gray-900 via-gray-950 to-red-950 rounded-3xl overflow-hidden shadow-xl flex flex-col md:flex-row items-center relative min-h-[85vh] border border-white/5">
            <div class="w-full md:w-[58%] p-8 md:p-14 relative z-10">
                <div class="inline-flex items-center gap-2 mb-4 bg-white/10 backdrop-blur-md px-3 py-1.5 rounded-xl border border-white/10">
                    <span class="w-2 h-2 rounded-full bg-red-500 animate-ping"></span>
                    <span class="text-[10px] font-extrabold text-red-400 uppercase tracking-widest">Eat Well. Live Well.</span>
                </div>
                <h1 class="text-3xl md:text-5xl font-black text-white leading-[1.15] tracking-tight">
                    Kreasi Resep Terbaik <br>
                    <span class="bg-clip-text text-transparent bg-gradient-to-r from-red-400 to-amber-400 font-black">Dapur Kamu Hari Ini</span>
                </h1>
                <p class="text-xs md:text-sm text-gray-300 font-medium mt-4 leading-relaxed max-w-lg">
                    Temukan ribuan resep praktis, anti-gagal, dan penuh rasa dari seluruh nusantara.
                    Mulai petualangan memasakmu dan sajikan kebahagiaan di meja makan sekarang!
                </p>
                <form action="index.php#resep" method="GET" class="mt-8 max-w-md bg-white p-2 rounded-2xl shadow-lg flex items-center gap-2">
                    <div class="flex-grow flex items-center pl-3 gap-2">
                        <i class="fas fa-search text-gray-400 text-sm"></i>
                        <input type="text" name="search" placeholder="Cari menu masakan atau kategori..." value="<?= htmlspecialchars($search) ?>" class="w-full outline-none text-sm font-medium text-gray-700 bg-transparent">
                    </div>
                    <button type="submit" class="bg-gradient-to-r from-orange-500 to-red-500 hover:from-orange-600 hover:to-red-600 text-white font-black text-xs px-5 py-3 rounded-xl uppercase tracking-wider transition duration-200 shadow-md shadow-orange-500/10">Cari</button>
                </form>
            </div>
            <div class="w-full md:w-[42%] h-[280px] md:h-[340px] flex items-center justify-center relative bg-gradient-to-bl from-red-950/20 via-black/40 to-transparent border-t md:border-t-0 md:border-l border-white/5 overflow-hidden">
                <div class="absolute w-60 h-60 bg-orange-500/10 rounded-full blur-[80px] pointer-events-none"></div>
                <div class="absolute w-64 h-64 border border-dashed border-white/20 rounded-full animate-slow-spin pointer-events-none flex items-center justify-center">
                    <div class="w-3 h-3 bg-amber-400 rounded-full absolute -top-1.5"></div>
                </div>
                <div class="p-2 bg-white/5 backdrop-blur-sm rounded-full shadow-2xl border border-white/10 transform hover:scale-105 duration-500 relative z-10 w-48 h-48 md:w-56 md:h-56 overflow-hidden">
                    <img id="bannerImage" src="<?= $list_gambar_banner[0]['src']; ?>" alt="<?= htmlspecialchars($list_gambar_banner[0]['alt']); ?>" class="w-full h-full object-cover rounded-full shadow-inner fade-transition opacity-100" onerror="this.src='https://placehold.co/400x400?text=Premium+Food'">
                </div>
            </div>
        </div>
    </div>

    <div id="resep" class="max-w-7xl mx-auto px-6 pb-16 mt-12 flex flex-col lg:flex-row gap-10">
        <div class="flex-grow">
            <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 mb-8 pb-3 border-b border-gray-200/60">
                <h2 class="text-xl font-black text-gray-900 tracking-tight flex items-center gap-2.5">
                    <span class="bg-orange-100 text-orange-600 w-8 h-8 rounded-xl flex items-center justify-center text-sm shadow-inner"></span> 
                    <?= !empty($search) ? 'Hasil Pencarian untuk: "' . htmlspecialchars($search) . '"' : 'Katalog Menu Unggulan' ?>
                </h2>
                <div class="flex items-center gap-2">
                    <?php if (!empty($search)): ?>
                        <a href="index.php#resep" class="text-xs font-bold text-red-500 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-full transition"><i class="fas fa-times mr-1"></i> Bersihkan</a>
                    <?php endif; ?>
                    <span class="text-xs font-bold text-gray-400 bg-gray-100 px-3 py-1.5 rounded-full">Total: <?= $data ? mysqli_num_rows($data) : 0 ?> Menu</span>
                </div>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-8">
                <?php if (!$data || mysqli_num_rows($data) == 0): ?>
                    <div class="col-span-full text-center py-16 bg-white rounded-2xl border-2 border-dashed border-gray-200 text-gray-400 italic">
                        <i class="fas fa-search text-3xl mb-2 text-gray-300 block"></i> Tidak ada resep yang cocok dengan pencarian Anda.
                    </div>
                <?php else: ?>
                    <?php while($row = mysqli_fetch_assoc($data)) { ?>
                    
                    <div class="group bg-white rounded-3xl shadow-sm hover:shadow-xl hover:-translate-y-1.5 border border-gray-100/80 overflow-hidden duration-300 flex flex-col justify-between">
                        <div class="h-48 bg-gray-50 overflow-hidden relative">
                            <img src="assets/<?= !empty($row['gambar']) ? $row['gambar'] : 'default.jpg' ?>" alt="Foto Masakan" class="w-full h-full object-cover group-hover:scale-110 duration-500" onerror="this.src='https://placehold.co/400x300?text=Foto+Masakan'">
                            <div class="absolute top-3 left-3 bg-white/90 backdrop-blur-md text-gray-900 text-[10px] font-black px-3 py-1.5 rounded-xl uppercase tracking-wider shadow-sm">
                                <span class="text-orange-500 mr-1">●</span> <?= htmlspecialchars($row['kategori']) ?>
                            </div>
                        </div>
                        <div class="p-6 flex-grow flex flex-col justify-between">
                            <div>
                                <h3 class="font-extrabold text-gray-900 text-lg group-hover:text-orange-600 duration-200 line-clamp-1">
                                    <?= htmlspecialchars($row['nama_resep']) ?>
                                </h3>
                                <p class="text-gray-400 text-xs mt-1.5 flex items-center gap-1">
                                    <i class="fas fa-layer-group text-gray-300"></i> Kategori: <span class="font-semibold text-gray-600"><?= htmlspecialchars($row['kategori']) ?></span>
                                </p>
                            </div>
                            
                            <div class="mt-6 pt-4 border-t border-gray-100/80 flex gap-2">
                                <a href="detail.php?id=<?= $row['id'] ?>" class="flex-grow text-center bg-gray-50 hover:bg-orange-500 text-gray-700 hover:text-white text-xs font-black py-3 rounded-2xl transition-all duration-300 flex items-center justify-center gap-1.5">
                                    <span>Detail</span>
                                    <i class="fas fa-chevron-right text-[10px]"></i>
                                </a>

                                <button onclick="exportFullPDF(this, '<?= $row['id'] ?>', '<?= htmlspecialchars($row['nama_resep'], ENT_QUOTES); ?>')"
                                   class="w-11 h-11 flex items-center justify-center bg-blue-50 hover:bg-blue-500 text-blue-600 hover:text-white border border-blue-200 rounded-2xl transition-all duration-200"
                                   title="Unduh PDF Lengkap">
                                    <i class="fas fa-file-pdf text-sm"></i>
                                </button>

                                <?php 
                                $protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http");
                                $domain_link = $protocol . "://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . "/detail.php?id=" . $row['id'];
                                $pesan_whatsapp = urlencode("Halo! Yuk coba intip resep rahasia rasanya mantap '" . $row['nama_resep'] . "' di CookBook! Akses link berikut ya: " . $domain_link);
                                ?>
                                <a href="https://api.whatsapp.com/send?text=<?= $pesan_whatsapp; ?>" target="_blank" class="w-11 h-11 flex items-center justify-center bg-green-50 hover:bg-green-500 text-green-600 hover:text-white border border-green-200 rounded-2xl transition-all duration-200" title="Bagikan Ke WhatsApp"><i class="fab fa-whatsapp text-sm"></i></a>
                                <?php if(isset($_SESSION['role']) && $_SESSION['role']=='admin'): ?>
                                <a href="edit.php?id=<?= $row['id']; ?>" class="w-11 h-11 flex items-center justify-center bg-yellow-50 hover:bg-yellow-500 text-yellow-600 hover:text-white border border-yellow-200 rounded-2xl transition-all duration-200" title="Edit"><i class="fas fa-edit text-xs"></i></a>
                                <a href="hapus.php?id=<?= $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus resep ini?')" class="w-11 h-11 flex items-center justify-center bg-red-50 hover:bg-red-500 text-red-500 hover:text-white border border-red-200 rounded-2xl transition-all duration-200" title="Hapus"><i class="fas fa-trash-alt text-xs"></i></a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div id="pdf-wrapper-<?= $row['id'] ?>" style="display: none;">
                        <div id="pdf-content-<?= $row['id'] ?>" style="width: 800px; padding: 40px; font-family: 'Segoe UI', Arial, sans-serif; background: #ffffff; color: #333;">
                            
                            <div style="text-align: center; border-bottom: 3px solid #ea580c; padding-bottom: 15px; margin-bottom: 25px;">
                                <h1 style="color: #ea580c; font-size: 34px; font-weight: 900; margin: 0;">
                                    <?= htmlspecialchars($row['nama_resep']) ?>
                                </h1>
                                <p style="margin-top: 15px; font-size: 14px;">
                                    <span style="background-color: #ffedd5; color: #ea580c; padding: 6px 16px; border-radius: 20px; font-weight: bold;">
                                        Kategori: <?= htmlspecialchars($row['kategori']) ?>
                                    </span>
                                </p>
                            </div>

                            <div style="text-align: center; margin-bottom: 30px;">
                                <img src="assets/<?= !empty($row['gambar']) ? htmlspecialchars($row['gambar']) : 'default.jpg' ?>" 
                                     style="max-width: 100%; max-height: 450px; border-radius: 12px; object-fit: cover; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                            </div>

                            <div style="margin-bottom: 30px;">
                                <h2 style="font-size: 22px; color: #1f2937; border-bottom: 2px solid #f3f4f6; padding-bottom: 8px; margin-bottom: 15px;">
                                    🛒 Bahan-bahan
                                </h2>
                                <div style="font-size: 15px; line-height: 1.8; color: #4b5563; white-space: pre-wrap;"><?= isset($row['bahan']) && !empty(trim($row['bahan'])) ? htmlspecialchars($row['bahan']) : '<em>(Data bahan tidak tersedia)</em>' ?></div>
                            </div>

                            <div>
                                <h2 style="font-size: 22px; color: #1f2937; border-bottom: 2px solid #f3f4f6; padding-bottom: 8px; margin-bottom: 15px;">
                                    🍳 Langkah Pembuatan
                                </h2>
                                <div style="font-size: 15px; line-height: 1.8; color: #4b5563; white-space: pre-wrap;"><?php 
                                        $langkah = isset($row['langkah']) && !empty(trim($row['langkah'])) ? $row['langkah'] : '<em>(Data langkah pembuatan tidak tersedia)</em>';
                                        echo htmlspecialchars($langkah);
                                    ?></div>
                            </div>

                            <div style="margin-top: 50px; text-align: center; font-size: 12px; color: #9ca3af; border-top: 1px solid #f3f4f6; padding-top: 15px;">
                                Dicetak dari Premium CookBook &copy; <?= date('Y'); ?>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <section id="artikel" class="max-w-7xl mx-auto px-6 py-20">
        <div class="text-center mb-14">
            <h2 class="text-4xl font-black text-gray-900">Artikel & Tips Kuliner</h2>
            <p class="text-gray-500 mt-3 max-w-2xl mx-auto">
                Temukan berbagai tips memasak, informasi bahan makanan, dan inspirasi kuliner untuk menemani aktivitas memasakmu.
            </p>
        </div>
        <div class="grid md:grid-cols-3 gap-8">
            <a href="https://food.detik.com/kabar-kuliner/d-4309994/kata-ahli-ini-trik-yang-bikin-nasi-goreng-buatan-resto-rasanya-enak" target="_blank" rel="noopener noreferrer" class="block bg-white rounded-3xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-xl hover:-translate-y-1.5 transition duration-300 group cursor-pointer">
                <div class="overflow-hidden h-56">
                    <img src="img/artikel1.jpg" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" onerror="this.src='https://placehold.co/600x400?text=Nasi+Goreng'">
                </div>
                <div class="p-6">
                    <span class="bg-orange-100 text-orange-600 px-3 py-1 rounded-full text-xs font-bold">Tips Memasak</span>
                    <h3 class="text-xl font-black text-gray-900 mt-4 mb-3 group-hover:text-orange-500 transition duration-300">
                        Rahasia Nasi Goreng Restoran yang Gurih dan Wangi
                    </h3>
                    <p class="text-gray-500 text-sm leading-relaxed mb-4">
                        Gunakan nasi dingin dan api besar saat memasak agar menghasilkan tekstur yang tidak lembek serta aroma yang lebih harum.
                    </p>
                    <div class="text-orange-500 text-sm font-bold flex items-center gap-2">Baca Selengkapnya <i class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition duration-300"></i></div>
                </div>
            </a>

            <a href="https://www.unileverfoodsolutions.co.id/id/inspirasi-chef/bumbu-dapur.html" class="block bg-white rounded-3xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-xl hover:-translate-y-1.5 transition duration-300 group cursor-pointer">
                <div class="overflow-hidden h-56">
                    <img src="img/artikel2.jpg" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" onerror="this.src='https://placehold.co/600x400?text=Bahan+Dapur'">
                </div>
                <div class="p-6">
                    <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-xs font-bold">Bahan Dapur</span>
                    <h3 class="text-xl font-black text-gray-900 mt-4 mb-3 group-hover:text-orange-500 transition duration-300">
                        5 Bumbu Dasar yang Wajib Ada di Dapur
                    </h3>
                    <p class="text-gray-500 text-sm leading-relaxed mb-4">
                        Bawang merah, bawang putih, cabai, kemiri, dan ketumbar merupakan bumbu utama dalam berbagai masakan Nusantara.
                    </p>
                    <div class="text-orange-500 text-sm font-bold flex items-center gap-2">Baca Selengkapnya <i class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition duration-300"></i></div>
                </div>
            </a>

            <a href="https://lamclinic.com/blog/why-cooking-as-a-family-is-worth-the-effort/" class="block bg-white rounded-3xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-xl hover:-translate-y-1.5 transition duration-300 group cursor-pointer">
                <div class="overflow-hidden h-56">
                    <img src="img/artikel3.jpg" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" onerror="this.src='https://placehold.co/600x400?text=Kesehatan'">
                </div>
                <div class="p-6">
                    <span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-xs font-bold">Kesehatan</span>
                    <h3 class="text-xl font-black text-gray-900 mt-4 mb-3 group-hover:text-orange-500 transition duration-300">
                        Manfaat Memasak Sendiri untuk Kesehatan Keluarga
                    </h3>
                    <p class="text-gray-500 text-sm leading-relaxed mb-4">
                        Memasak sendiri membantu mengontrol kualitas bahan, kebersihan makanan, dan kandungan gizi setiap hidangan.
                    </p>
                    <div class="text-orange-500 text-sm font-bold flex items-center gap-2">Baca Selengkapnya <i class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition duration-300"></i></div>
                </div>
            </a>
        </div>
    </section>

    <section id="tentang" class="bg-white border-t border-gray-100 py-20">
        <div class="max-w-5xl mx-auto px-6 text-center">
            <h2 class="text-4xl font-black text-gray-900 mb-4">Kontak Kami</h2>
            <p class="text-gray-500 mb-10">
                Hubungi kami jika memiliki pertanyaan, saran, atau ingin berbagi resep terbaikmu.
            </p>
            <div class="grid md:grid-cols-3 gap-6">
                <div class="bg-orange-50 p-6 rounded-3xl">
                    <h3 class="font-bold text-orange-600 mb-2">Email</h3>
                    <p>cookbook@gmail.com</p>
                </div>
                <div class="bg-orange-50 p-6 rounded-3xl">
                    <h3 class="font-bold text-orange-600 mb-2">WhatsApp</h3>
                    <p>0812-3456-7890</p>
                </div>
                <div class="bg-orange-50 p-6 rounded-3xl">
                    <h3 class="font-bold text-orange-600 mb-2">Alamat</h3>
                    <p>Bangkalan, Madura</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-white border-t border-gray-100 py-8 text-center text-xs text-gray-400 font-medium">
        <p>&copy; 2026 CookBook Web CopyRight Rey & Merrin.</p>
    </footer>

    <script>
        // Banner Image Script
        const resepImages = <?= json_encode($list_gambar_banner); ?>;
        const imgElement = document.getElementById('bannerImage');
        let lastIndex = 0;

        function changeImageRandomly() {
            if (!resepImages || resepImages.length <= 1 || !imgElement) return;
            let randomIndex;
            do {
                randomIndex = Math.floor(Math.random() * resepImages.length);
            } while (randomIndex === lastIndex);
            lastIndex = randomIndex;
            const nextImage = resepImages[randomIndex];
            imgElement.style.opacity = '0';
            setTimeout(() => {
                imgElement.src = nextImage.src;
                imgElement.alt = nextImage.alt;
                imgElement.style.opacity = '1';
            }, 400);
        }

        if (resepImages && resepImages.length > 1) {
            setInterval(changeImageRandomly, 5000);
        }

        function exportFullPDF(btn, id, namaResep) {
            const wrapper = document.getElementById('pdf-wrapper-' + id);
            const element = document.getElementById('pdf-content-' + id);

            if (!wrapper || !element) {
                alert("Template resep tidak ditemukan!");
                return;
            }

            const btnHTML = btn ? btn.innerHTML : '';
            if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fas fa-spinner fa-spin text-sm"></i>'; }

            // Tampilkan elemen aslinya (BUKAN hasil clone) tapi taruh di luar
            // area layar yang kelihatan, supaya html2canvas bisa motret dengan benar
            // tanpa mengganggu tampilan halaman untuk user.
            wrapper.style.cssText = 'display:block; position:fixed; left:-9999px; top:0; z-index:-1; background:#ffffff;';

            function resetUI() {
                wrapper.style.cssText = 'display:none;';
                if (btn) { btn.disabled = false; btn.innerHTML = btnHTML; }
            }

            // Pastikan gambar resep ini sudah selesai dimuat sebelum dipotret
            const images = element.querySelectorAll('img');
            const imagePromises = Array.from(images).map((img) => {
                return new Promise((resolve) => {
                    if (img.complete && img.naturalHeight !== 0) {
                        resolve();
                    } else {
                        img.addEventListener('load', resolve);
                        img.addEventListener('error', resolve);
                    }
                });
            });

            Promise.all(imagePromises).then(() => {
                return new Promise((resolve) => {
                    requestAnimationFrame(() => requestAnimationFrame(resolve));
                });
            }).then(() => {
                // html2canvas-pro: fork yang sudah support warna modern (oklch dkk)
                // yang dipakai Tailwind, beda dengan html2canvas lawas bawaan html2pdf.js.
                return html2canvas(element, {
                    scale: 2,
                    useCORS: true,
                    allowTaint: true,
                    backgroundColor: '#ffffff',
                    windowWidth: 800
                });
            }).then((canvas) => {
                if (!canvas.width || !canvas.height) {
                    throw new Error('Canvas hasil render kosong (lebar/tinggi 0).');
                }

                const { jsPDF } = window.jspdf;
                const pdf = new jsPDF('p', 'mm', 'a4');

                const pageWidth = pdf.internal.pageSize.getWidth();
                const pageHeight = pdf.internal.pageSize.getHeight();
                const margin = 10;
                const imgWidth = pageWidth - margin * 2;
                const imgHeight = (canvas.height * imgWidth) / canvas.width;
                const imgData = canvas.toDataURL('image/jpeg', 0.98);

                const usableHeight = pageHeight - margin * 2;
                let heightLeft = imgHeight;
                let position = margin;

                pdf.addImage(imgData, 'JPEG', margin, position, imgWidth, imgHeight);
                heightLeft -= usableHeight;

                // Kalau resepnya panjang dan nggak cukup 1 halaman, otomatis lanjut ke halaman berikutnya
                while (heightLeft > 0) {
                    position = margin - (imgHeight - heightLeft);
                    pdf.addPage();
                    pdf.addImage(imgData, 'JPEG', margin, position, imgWidth, imgHeight);
                    heightLeft -= usableHeight;
                }

                pdf.save('Resep_' + namaResep.replace(/[^a-zA-Z0-9]/g, '_') + '.pdf');
                resetUI();
            }).catch((err) => {
                console.error('Gagal membuat PDF:', err);
                alert('Gagal membuat PDF: ' + (err && err.message ? err.message : err));
                resetUI();
            });
        }
    </script>
</body>
</html>