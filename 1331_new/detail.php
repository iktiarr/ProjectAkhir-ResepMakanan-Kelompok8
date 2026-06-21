<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM resep WHERE id='$id'");
$row = mysqli_fetch_assoc($query);

if (!$row) {
    echo "<script>window.location='index.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($row['nama_resep']) ?> - CookBook 🥘</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.2/dist/jspdf.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/html2canvas-pro@1.5.11/dist/html2canvas-pro.min.js"></script>
</head>
<body class="bg-orange-50 py-10">

    <div class="max-w-2xl mx-auto mb-4">
        <div class="bg-white border border-orange-100 rounded-2xl shadow-sm p-4 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-gray-800">
                    📄 Cetak Resep Ini
                </h3>
                <p class="text-xs text-gray-500">
                    Simpan resep lengkap ini dalam format PDF ke perangkatmu
                </p>
            </div>
            
            <button onclick="downloadResepPDF()"
               class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-xl text-sm font-bold transition cursor-pointer flex items-center gap-2 shadow-sm">
                <i class="fas fa-file-download"></i> Download PDF
            </button>
        </div>
    </div>

    <div class="max-w-2xl mx-auto bg-white rounded-2xl shadow border border-orange-100 overflow-hidden">

        <div class="h-64 bg-orange-100">
            <img src="assets/<?= htmlspecialchars($row['gambar'] ?? 'default.jpg') ?>"
                 class="w-full h-full object-cover"
                 onerror="this.src='https://placehold.co/800x400?text=Foto+Resep'">
        </div>

        <div class="p-6 md:p-8">

            <span class="bg-orange-100 text-orange-600 text-[10px] font-black px-2.5 py-1 rounded uppercase tracking-wider">
                <?= htmlspecialchars($row['kategori']) ?>
            </span>

            <h1 class="text-3xl font-black text-gray-900 mt-2 mb-6">
                <?= htmlspecialchars($row['nama_resep']) ?>
            </h1>

            <div class="space-y-6 text-sm leading-relaxed">

                <div>
                    <h3 class="font-bold text-gray-900 border-l-4 border-orange-500 pl-2 mb-2 uppercase text-xs tracking-wider">
                        🛒 Bahan-Bahan:
                    </h3>
                    <p class="text-gray-700 whitespace-pre-line"><?= htmlspecialchars($row['bahan']) ?></p>
                </div>

                <div>
                    <h3 class="font-bold text-gray-900 border-l-4 border-orange-500 pl-2 mb-2 uppercase text-xs tracking-wider">
                        🍳 Langkah Memasak:
                    </h3>
                    <p class="text-gray-700 whitespace-pre-line"><?= htmlspecialchars($row['langkah']) ?></p>
                </div>

                <?php if (!empty($row['video_youtube'])): ?>
                <div class="mt-8 pt-6 border-t border-gray-100">

                    <h3 class="font-bold text-gray-900 border-l-4 border-red-500 pl-2 mb-4 uppercase text-xs tracking-wider flex items-center gap-1.5">
                        <i class="fab fa-youtube text-red-600 text-sm"></i>
                        Video Tutorial Memasak:
                    </h3>

                    <?php
                    $url = $row['video_youtube'];
                    $video_id = '';

                    if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/\s]{11})%i', $url, $match)) {
                        $video_id = $match[1];
                    }
                    ?>

                    <?php if (!empty($video_id)): ?>
                        <div class="relative w-full aspect-video rounded-xl overflow-hidden shadow-sm border border-gray-100">
                            <iframe
                                class="absolute top-0 left-0 w-full h-full"
                                src="https://www.youtube.com/embed/<?= $video_id; ?>"
                                title="YouTube video player"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                allowfullscreen>
                            </iframe>
                        </div>
                    <?php else: ?>
                        <a href="<?= htmlspecialchars($url); ?>"
                           target="_blank"
                           class="inline-flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white text-xs font-bold py-2.5 px-4 rounded-xl transition duration-200 shadow-sm">
                            <i class="fab fa-youtube"></i>
                            Tonton di YouTube
                        </a>
                    <?php endif; ?>

                </div>
                <?php endif; ?>

            </div>

            <div class="mt-8 pt-6 border-t border-orange-50 flex justify-between items-center">
                <a href="index.php"
                   class="text-xs font-bold text-gray-400 hover:text-orange-500 transition duration-200 flex items-center gap-1">
                    <i class="fas fa-arrow-left text-[10px]"></i>
                    Kembali ke Katalog
                </a>
            </div>

        </div>

    </div>

    <div id="pdf-template-wrapper" style="display: none;">
        <div id="pdf-template-resep" style="width: 800px; padding: 40px; font-family: 'Segoe UI', Arial, sans-serif; background: #ffffff; color: #333;">
            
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
                <div style="font-size: 15px; line-height: 1.8; color: #4b5563; white-space: pre-wrap;"><?= htmlspecialchars($row['bahan']) ?></div>
            </div>

            <div>
                <h2 style="font-size: 22px; color: #1f2937; border-bottom: 2px solid #f3f4f6; padding-bottom: 8px; margin-bottom: 15px;">
                    🍳 Langkah Memasak
                </h2>
                <div style="font-size: 15px; line-height: 1.8; color: #4b5563; white-space: pre-wrap;"><?= htmlspecialchars($row['langkah']) ?></div>
            </div>

            <div style="margin-top: 50px; text-align: center; font-size: 12px; color: #9ca3af; border-top: 1px solid #f3f4f6; padding-top: 15px;">
                Dicetak dari Premium CookBook &copy; <?= date('Y'); ?>
            </div>
        </div>
    </div>

    <script>
        function downloadResepPDF() {
            const wrapper = document.getElementById('pdf-template-wrapper');
            const element = document.getElementById('pdf-template-resep');
            const btn = document.querySelector('button[onclick="downloadResepPDF()"]');
            const btnHTML = btn ? btn.innerHTML : '';

            if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Membuat PDF...'; }

            // Tampilkan elemen aslinya (BUKAN hasil clone) tapi taruh di luar
            // area layar yang kelihatan, supaya tetap "nyata" dirender browser
            // tanpa mengganggu tampilan halaman untuk user.
            wrapper.style.cssText = 'display:block; position:fixed; left:-9999px; top:0; z-index:-1; background:#ffffff;';

            function resetUI() {
                wrapper.style.cssText = 'display:none;';
                if (btn) { btn.disabled = false; btn.innerHTML = btnHTML; }
            }

            // Pastikan SEMUA gambar di dalam template (foto resep) benar-benar
            // selesai dimuat dulu sebelum mulai memotret elemennya.
            const images = element.querySelectorAll('img');
            const imagePromises = Array.from(images).map((img) => {
                return new Promise((resolve) => {
                    if (img.complete && img.naturalHeight !== 0) {
                        resolve();
                    } else {
                        img.addEventListener('load', resolve);
                        img.addEventListener('error', resolve); // tetap lanjut walau 1 gambar gagal
                    }
                });
            });

            Promise.all(imagePromises).then(() => {
                // Beri jeda 2 frame supaya browser benar-benar selesai melayout
                // elemen yang baru saja ditampilkan (display:none -> block).
                return new Promise((resolve) => {
                    requestAnimationFrame(() => requestAnimationFrame(resolve));
                });
            }).then(() => {
                // html2canvas-pro: fork aktif yang sudah support warna modern (oklch dkk)
                // yang dipakai Tailwind, beda dengan html2canvas lawas bawaan html2pdf.js
                // yang suka gagal/blank kalau ketemu warna model baru.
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

                let namaFile = 'Resep_<?= preg_replace("/[^a-zA-Z0-9]/", "_", $row['nama_resep']) ?>.pdf';
                pdf.save(namaFile);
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