<?php
session_start();
include "../config/config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== "admin") {
    header("Location: ../auth/login.php");
    exit;
}

$id = intval($_GET['id']);
$data = mysqli_query($koneksi, "SELECT * FROM data_aspirasi WHERE id_aspirasi='$id'");
$row = mysqli_fetch_assoc($data);

if (!$row) {
    die("Data tidak ditemukan");
}

if (isset($_POST['update'])) {
    $sarana = mysqli_real_escape_string($koneksi, $_POST['sarana']);
    $status = mysqli_real_escape_string($koneksi, $_POST['status']);
    $progress = intval($_POST['progress_persen']);
    $tgl_mulai = $_POST['tanggal_mulai'];
    $tgl_selesai = $_POST['tanggal_selesai'];

    mysqli_query($koneksi, "UPDATE data_aspirasi SET 
        sarana='$sarana',
        status='$status',
        progress_persen='$progress',
        tanggal_mulai='$tgl_mulai',
        tanggal_selesai='$tgl_selesai'
        WHERE id_aspirasi='$id'
    ");

    header("Location: dashboard.php?msg=updated");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-10">

<div class="max-w-xl mx-auto bg-white p-6 rounded-2xl shadow">

<h2 class="text-xl font-bold mb-4">Edit Aspirasi</h2>

<form method="POST" class="space-y-4">

    <div>
        <label>Sarana</label>
        <input type="text" name="sarana" value="<?= $row['sarana'] ?>" class="w-full border p-2 rounded">
    </div>

    <div>
        <label>Deskripsi</label>
        <div class="bg-gray-100 p-3 rounded text-sm"><?= $row['deskripsi'] ?></div>
    </div>

    <div>
        <label>Status</label>
        <select name="status" class="w-full border p-2 rounded">
            <option <?= $row['status']=='direncanakan'?'selected':'' ?>>direncanakan</option>
            <option <?= $row['status']=='diproses'?'selected':'' ?>>diproses</option>
            <option <?= $row['status']=='selesai'?'selected':'' ?>>selesai</option>
        </select>
    </div>

    <div>
        <label>Progress</label>
        <input type="number" name="progress_persen" value="<?= $row['progress_persen'] ?>" class="w-full border p-2 rounded">
    </div>

    <div>
        <label>Tanggal Mulai</label>
        <input type="date" name="tanggal_mulai" value="<?= $row['tanggal_mulai'] ?>" class="w-full border p-2 rounded">
    </div>

    <div>
        <label>Tanggal Selesai</label>
        <input type="date" name="tanggal_selesai" value="<?= $row['tanggal_selesai'] ?>" class="w-full border p-2 rounded">
    </div>

    <button name="update" class="bg-orange-500 text-white px-4 py-2 rounded">
        Simpan
    </button>

</form>

</div>

</body>
</html>