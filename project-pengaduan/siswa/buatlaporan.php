<?php
session_start();
include "../config/config.php";

if ($_SESSION['role'] != "siswa") {
    header("location:../auth/login.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $sarana = mysqli_real_escape_string($koneksi, $_POST['sarana']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);

    // Upload gambar
    $gambar = '';
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
        $allowed = ['jpg','jpeg','png','gif'];
        $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {
            $namaBaru = uniqid() . '.' . $ext;
            $path = "../img/" . $namaBaru;

            if (move_uploaded_file($_FILES['gambar']['tmp_name'], $path)) {
                $gambar = $namaBaru;
            } else {
                $error = "Upload gambar gagal!";
            }
        } else {
            $error = "Format gambar tidak didukung!";
        }
    }

    if (empty($error)) {
        mysqli_query($koneksi, "
            INSERT INTO data_aspirasi 
            (sarana, deskripsi, status, progress_persen, gambar) 
            VALUES 
            ('$sarana', '$deskripsi', 'direncanakan', 0, '$gambar')
        ");

        $success = "Laporan berhasil dikirim!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Buat Laporan</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-10">

<div class="max-w-2xl mx-auto mt-10 bg-white p-8 rounded-xl shadow">

    <!-- TITLE -->
    <h1 class="text-2xl font-bold mb-6 text-orange-500 flex items-center gap-2">
        <i class="bi bi-plus-circle"></i> Tambah Pengaduan
    </h1>

    <!-- ALERT -->
    <?php if ($error): ?>
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            <?= $success ?>
        </div>
    <?php endif; ?>

    <!-- FORM -->
    <form method="POST" enctype="multipart/form-data" class="space-y-4">

        <!-- SARANA -->
        <div>
            <label class="block font-semibold mb-1">Sarana</label>
            <input type="text" name="sarana" required
                value="<?= htmlspecialchars($_POST['sarana'] ?? '') ?>"
                class="w-full border border-gray-200 focus:border-orange-400 focus:ring-1 focus:ring-orange-300 p-2 rounded outline-none">
        </div>

        <!-- DESKRIPSI -->
        <div>
            <label class="block font-semibold mb-1">Deskripsi</label>
            <textarea name="deskripsi" rows="4" required
                class="w-full border border-gray-200 focus:border-orange-400 focus:ring-1 focus:ring-orange-300 p-2 rounded outline-none"><?= htmlspecialchars($_POST['deskripsi'] ?? '') ?></textarea>
        </div>

        <!-- STATUS -->
        <div>
            <label class="block font-semibold mb-1">Status</label>
            <select name="status" required
                class="w-full border border-gray-200 focus:border-orange-400 focus:ring-1 focus:ring-orange-300 p-2 rounded outline-none">
                <option value="">-- Pilih Status --</option>
                <option value="direncanakan">Direncanakan</option>
                <option value="diproses">Diproses</option>
                <option value="selesai">Selesai</option>
            </select>
        </div>

        <!-- PROGRESS -->
        <div>
            <label class="block font-semibold mb-1">Progress (%)</label>
            <input type="number" name="progress_persen" min="0" max="100"
                value="<?= htmlspecialchars($_POST['progress_persen'] ?? 0) ?>"
                class="w-full border border-gray-200 focus:border-orange-400 focus:ring-1 focus:ring-orange-300 p-2 rounded outline-none">
        </div>

        <!-- TANGGAL -->
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block font-semibold mb-1">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai"
                    value="<?= htmlspecialchars($_POST['tanggal_mulai'] ?? '') ?>"
                    class="w-full border border-gray-200 p-2 rounded focus:border-orange-400 focus:ring-1 focus:ring-orange-300 outline-none">
            </div>

            <div>
                <label class="block font-semibold mb-1">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai"
                    value="<?= htmlspecialchars($_POST['tanggal_selesai'] ?? '') ?>"
                    class="w-full border border-gray-200 p-2 rounded focus:border-orange-400 focus:ring-1 focus:ring-orange-300 outline-none">
            </div>
        </div>

        <!-- GAMBAR -->
        <div>
            <label class="block font-semibold mb-1">Upload Gambar</label>
            <input type="file" name="gambar"
                class="w-full border border-gray-200 p-2 rounded bg-white">
        </div>

        <!-- BUTTON -->
        <div class="flex gap-3 pt-2">
            <button type="submit"
                class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded w-full font-semibold shadow">
                Simpan Pengaduan
            </button>

            <a href="dashboard.php"
                class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded w-full text-center font-semibold">
                Kembali
            </a>
        </div>

    </form>

</div>

</body>
</html>