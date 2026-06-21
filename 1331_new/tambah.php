
<?php
session_start();
include 'koneksi.php';

if (
    !isset($_SESSION['login']) ||
    $_SESSION['role'] != 'admin'
) {
    die("Akses ditolak!");
}

if (isset($_POST['simpan'])) {

    $nama_resep = mysqli_real_escape_string($conn, $_POST['nama_resep']);
    $kategori   = mysqli_real_escape_string($conn, $_POST['kategori']);
    $bahan      = mysqli_real_escape_string($conn, $_POST['bahan']);
    $langkah    = mysqli_real_escape_string($conn, $_POST['langkah']);
    $video_youtube = mysqli_real_escape_string($conn, $_POST['video_youtube']);

    $gambar = "default.jpg";
    $file_pdf = "";

    // Upload gambar thumbnail
    if(isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0){

        $namaFile = time() . "_" . basename($_FILES['gambar']['name']);
        $target = "assets/" . $namaFile;

        $extGambar = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

        if(in_array($extGambar, ['jpg','jpeg','png','gif','webp'])){

            if(move_uploaded_file($_FILES['gambar']['tmp_name'], $target)){
                $gambar = $namaFile;
            }

        }
    }

    // Upload file PDF resep
    if(isset($_FILES['file_pdf']) && $_FILES['file_pdf']['error'] == 0){

        $namaPdf = time() . "_" . basename($_FILES['file_pdf']['name']);
        $targetPdf = "assets/" . $namaPdf;

        $ext = strtolower(pathinfo($namaPdf, PATHINFO_EXTENSION));

        if($ext == "pdf"){
            if(move_uploaded_file($_FILES['file_pdf']['tmp_name'], $targetPdf)){
                $file_pdf = $namaPdf;
            }
        }
    }

    $insert = mysqli_query($conn, "
        INSERT INTO resep
        (nama_resep, kategori, bahan, langkah, gambar, video_youtube, file_pdf)
        VALUES
        (
            '$nama_resep',
            '$kategori',
            '$bahan',
            '$langkah',
            '$gambar',
            '$video_youtube',
            '$file_pdf'
        )
    ");

    if ($insert) {
        echo "<script>
                alert('Resep berhasil ditambahkan!');
                window.location='index.php';
              </script>";
    } else {
        echo "<script>alert('Gagal menambahkan resep!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Resep - CookBook</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-orange-50 py-10">

    <div class="max-w-xl mx-auto bg-white p-8 rounded-2xl shadow border border-orange-100">

        <h2 class="text-xl font-black text-gray-900 mb-6 border-b-2 border-orange-200 pb-2">
            ➕ Tambah Resep Baru
        </h2>

        <form action="" method="POST" enctype="multipart/form-data" class="space-y-4 text-sm">

            <div>
                <label class="block font-bold text-gray-600 mb-1">
                    Upload Gambar
                </label>

                <input
                    type="file"
                    name="gambar"
                    accept="image/*"
                    class="w-full px-4 py-2 border border-gray-200 rounded-xl focus:outline-none focus:border-orange-500">

                <p class="text-xs text-gray-400 mt-1">
                    Gambar ini akan digunakan sebagai thumbnail resep.
                </p>
            </div>

            <div>
                <label class="block font-bold text-gray-600 mb-1">
                    Nama Resep / Masakan
                </label>

                <input
                    type="text"
                    name="nama_resep"
                    class="w-full px-4 py-2 border border-gray-200 rounded-xl focus:outline-none focus:border-orange-500"
                    required
                    placeholder="Contoh: Nasi Goreng Kampung">
            </div>

            <div>
                <label class="block font-bold text-gray-600 mb-1">
                    Kategori
                </label>

                <input
                    type="text"
                    name="kategori"
                    class="w-full px-4 py-2 border border-gray-200 rounded-xl focus:outline-none focus:border-orange-500"
                    required
                    placeholder="Makanan / Minuman / Camilan">
            </div>

            <div>
                <label class="block font-bold text-gray-600 mb-1">
                    Bahan-Bahan
                </label>

                <textarea
                    name="bahan"
                    rows="4"
                    class="w-full px-4 py-2 border border-gray-200 rounded-xl focus:outline-none focus:border-orange-500"
                    placeholder="- 2 piring nasi&#10;- 2 siung bawang putih"
                    required></textarea>
            </div>

            <div>
                <label class="block font-bold text-gray-600 mb-1">
                    Langkah Memasak
                </label>

                <textarea
                    name="langkah"
                    rows="4"
                    class="w-full px-4 py-2 border border-gray-200 rounded-xl focus:outline-none focus:border-orange-500"
                    placeholder="1. Tumis bawang hingga harum...&#10;2. Masukkan nasi..."
                    required></textarea>
            </div>

            <div>
                <label class="block font-bold text-gray-600 mb-1">
                    Upload File PDF Resep (Opsional)
                </label>

                <input
                    type="file"
                    name="file_pdf"
                    accept=".pdf"
                    class="w-full px-4 py-2 border border-gray-200 rounded-xl focus:outline-none focus:border-orange-500">
            </div>

            <div class="mb-4">
                <label class="block font-bold mb-1 text-sm text-gray-700">
                    Link Video YouTube Tutorial (Opsional)
                </label>

                <div class="relative">
                    <input
                        type="url"
                        name="video_youtube"
                        placeholder="Contoh: https://www.youtube.com/watch?v=xxxxxx"
                        class="w-full px-4 py-2 border border-gray-200 rounded-xl focus:outline-none focus:border-orange-500">
                </div>
            </div>

            <div class="flex gap-3 pt-4">
                <button
                    type="submit"
                    name="simpan"
                    class="flex-1 bg-orange-500 text-white font-bold py-2 rounded-xl hover:bg-orange-600 transition">
                    Simpan Resep
                </button>

                <a href="index.php"
                   class="px-5 bg-gray-100 text-gray-600 font-bold py-2 rounded-xl hover:bg-gray-200 transition text-center">
                    Batal
                </a>
            </div>

        </form>

    </div>

</body>
</html>
