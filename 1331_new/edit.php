<?php
session_start();
include 'koneksi.php';

if(
    !isset($_SESSION['login']) ||
    $_SESSION['role'] != 'admin'
){
    die("Akses ditolak!");
}

// Gunakan Prepared Statement untuk mengambil data awal demi keamanan
$id = $_GET['id'];
$stmt_get = mysqli_prepare($conn, "SELECT * FROM resep WHERE id = ?");
mysqli_stmt_bind_param($stmt_get, "i", $id);
mysqli_stmt_execute($stmt_get);
$data = mysqli_stmt_get_result($stmt_get);
$row = mysqli_fetch_assoc($data);

if(!$row) {
    die("Data tidak ditemukan!");
}

if(isset($_POST['update'])){

    // Ambil data dan bersihkan spasi di awal/akhir
    $nama_resep    = trim($_POST['nama_resep']);
    $kategori      = trim($_POST['kategori']);
    $bahan         = trim($_POST['bahan']);
    $langkah       = trim($_POST['langkah']);
    $video_youtube = trim($_POST['video_youtube']); 
    
    // Default gambar lama
    $gambar = $row['gambar'];

    // Proses upload gambar baru jika ada
    if(isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0){
        $namaFile = time().'_'.basename($_FILES['gambar']['name']);
        
        // Pastikan folder assets sudah ada
        if(move_uploaded_file($_FILES['gambar']['tmp_name'], 'assets/'.$namaFile)){
            // Hapus gambar lama jika ada dan bukan gambar default (opsional)
            if($row['gambar'] && file_exists('assets/'.$row['gambar'])){
                unlink('assets/'.$row['gambar']);
            }
            $gambar = $namaFile;
        }
    }

    // Eksekusi Update menggunakan Prepared Statement secara benar
    $query_update = "UPDATE resep SET nama_resep = ?, kategori = ?, bahan = ?, langkah = ?, gambar = ?, video_youtube = ? WHERE id = ?";
    $stmt_update = mysqli_prepare($conn, $query_update);
    
    // s = string, i = integer. Total ada 6 string dan 1 integer ("ssssssi")
    mysqli_stmt_bind_param($stmt_update, "ssssssi", $nama_resep, $kategori, $bahan, $langkah, $gambar, $video_youtube, $id);
    $update = mysqli_stmt_execute($stmt_update);

    if($update){
        echo "<script>
        alert('Data berhasil diubah');
        window.location='index.php';
        </script>";
        exit;
    } else {
        echo "Gagal mengupdate data: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Resep</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-orange-50 py-10">

<div class="max-w-xl mx-auto bg-white p-8 rounded-2xl shadow border border-orange-100">

    <h2 class="text-xl font-black text-gray-900 mb-6 border-b-2 border-orange-200 pb-2">
        ✏️ Edit Resep
    </h2>

    <form method="POST" enctype="multipart/form-data" class="space-y-4">

        <div>
            <label class="block font-bold mb-1">Nama Resep</label>
            <input type="text"
                   name="nama_resep"
                   value="<?= htmlspecialchars($row['nama_resep']) ?>"
                   class="w-full px-4 py-2 border rounded-xl"
                   required>
        </div>

        <div>
            <label class="block font-bold mb-1">Kategori</label>
            <input type="text"
                   name="kategori"
                   value="<?= htmlspecialchars($row['kategori']) ?>"
                   class="w-full px-4 py-2 border rounded-xl"
                   required>
        </div>

        <div>
            <label class="block font-bold mb-1">Bahan</label>
            <textarea name="bahan"
                      rows="4"
                      class="w-full px-4 py-2 border rounded-xl"
                      required><?= htmlspecialchars($row['bahan']) ?></textarea>
        </div>

        <div>
            <label class="block font-bold mb-1">Langkah</label>
            <textarea name="langkah"
                      rows="4"
                      class="w-full px-4 py-2 border rounded-xl"
                      required><?= htmlspecialchars($row['langkah']) ?></textarea>
        </div>

        <div>
            <label class="block font-bold mb-1">Link Video YouTube Tutorial</label>
            <input type="url" 
                   name="video_youtube" 
                   value="<?= isset($row['video_youtube']) ? htmlspecialchars($row['video_youtube']) : '' ?>" 
                   placeholder="Masukkan link video YouTube baru" 
                   class="w-full px-4 py-2 border rounded-xl">
        </div>

        <div>
            <label class="block font-bold mb-1">Gambar Saat Ini</label>
            <?php if(!empty($row['gambar'])): ?>
                <img src="assets/<?= $row['gambar'] ?>" class="w-40 rounded-xl border mb-3">
            <?php endif; ?>
            <input type="file"
                   name="gambar"
                   class="w-full px-4 py-2 border rounded-xl">
        </div>

        <div class="flex gap-3">
            <button type="submit"
                    name="update"
                    class="flex-1 bg-yellow-500 text-white font-bold py-2 rounded-xl &quot;">
                Update
            </button>

            <a href="index.php"
               class="flex-1 bg-gray-200 text-center py-2 rounded-xl font-bold">
                Batal
            </a>
        </div>

    </form>

</div>

</body>
</html>