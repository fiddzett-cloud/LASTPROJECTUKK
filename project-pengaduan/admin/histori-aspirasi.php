<?php
session_start();
include "../config/config.php";

// Proteksi halaman
if ($_SESSION['role'] != "admin") {
    header("location:../auth/login.php");
    exit;
}

// Ambil nama user dari session (Pastikan saat login kamu sudah menyimpan $_SESSION['nama'])
// Jika belum ada, kita gunakan fallback 'Admin'
$nama_user = $_SESSION['nama'] ?? 'Admin';

// Fungsi cek tabel (sama seperti dashboard kamu)
function tableExists($conn, $tableName) {
    $tableName = mysqli_real_escape_string($conn, $tableName);
    $result = mysqli_query($conn, "SHOW TABLES LIKE '$tableName'");
    return $result && mysqli_num_rows($result) > 0;
}

$table = tableExists($koneksi, 'data_aspirasi') ? 'data_aspirasi' : 'progres_perbaikan';
$dateField = ($table === 'data_aspirasi') ? 'created_at' : 'tanggal_mulai';

// Query semua data aspirasi milik siswa yang sedang login 
// (Asumsi ada kolom 'id_user' atau 'username' di tabel aspirasi kamu untuk memfilter)
// Jika ingin menampilkan semua untuk testing, hapus bagian WHERE
$query = mysqli_query($koneksi, "SELECT * FROM $table ORDER BY $dateField DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Histori Aspirasi - SuaraSiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
   <style>
body {
    background: linear-gradient(135deg, #f8fafc, #fff7ed);
    padding-bottom: 120px;
}

.card {
    border-radius: 16px;
}

.btn-primary {
    background: #f97316;
    border: none;
}
.btn-primary:hover {
    background: #ea580c;
}

.progress-bar {
    background: linear-gradient(90deg, #fb923c, #facc15);
}

/* Header Style */
.top-header {
    background: white;
    border-bottom: 1px solid #e5e7eb;
    padding: 1rem 0;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    position: sticky;
    top: 0;
    z-index: 40;
}

.top-header-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 1.5rem;
}

.top-header-logo {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.top-header-logo img {
    height: 45px;
}

.top-header-brand {
    display: flex;
    flex-direction: column;
}

.top-header-brand span {
    font-weight: 700;
    background: linear-gradient(to right, #ea580c, #f97316);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-size: 1.25rem;
}

.top-header-brand small {
    color: #6b7280;
    font-size: 0.7rem;
    font-weight: 500;
    letter-spacing: 0.1em;
    text-transform: uppercase;
}
</style>
</head>
<body class="text-gray-800">

<!-- TOP HEADER -->
<div class="top-header">
    <div class="top-header-content">
        <div class="top-header-logo">
            <img src="../img/logostm.png">
            <div class="top-header-brand">
                <span>SMKN 67 GARUT</span>
                <small>Sekolah Menengah Kejuruan Negeri 67 Garut</small>
            </div>
        </div>
        <a href="../auth/logout.php" class="btn btn-danger btn-sm rounded-pill">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
</div>

<!-- NAVIGATION BAR -->
<div class="bg-white border-b border-gray-200 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Mobile menu button -->
            <div class="md:hidden">
                <button id="mobile-menu-button" class="text-gray-500 hover:text-gray-700 focus:outline-none focus:text-gray-700">
                    <i class="bi bi-list text-2xl"></i>
                </button>
            </div>
            <!-- Desktop Navigation -->
            <nav class="hidden md:flex space-x-8">
                <a href="dashboard.php" class="nav-item active flex items-center px-3 py-2 text-sm font-medium text-gray-500 hover:text-orange-600 hover:border-orange-600 border-b-2 border-transparent transition">
                    <i class="bi bi-house-door-fill mr-2"></i>
                    Dashboard
                </a>
                <a href="list_aspirasi.php" class="nav-item flex items-center px-3 py-2 text-sm font-medium text-gray-500 hover:text-orange-600 hover:border-orange-600 border-b-2 border-transparent transition">
                    <i class="bi bi-list-check mr-2"></i>
                    List Aspirasi
                </a>
                <a href="histori-aspirasi.php" class="nav-item active flex items-center px-3 py-2 text-sm font-medium text-orange-600 border-b-2 border-orange-600">
                    <i class="bi bi-clock-history mr-2"></i>
                    Histori Aspirasi
                </a>
                <a href="data-siswa.php" class="nav-item flex items-center px-3 py-2 text-sm font-medium text-gray-500 hover:text-orange-600 hover:border-orange-600 border-b-2 border-transparent transition">
                    <i class="bi bi-people-fill mr-2"></i>
                    Data Siswa
                </a>
               
                <a href="progresperbaikan.php" class="nav-item flex items-center px-3 py-2 text-sm font-medium text-gray-500 hover:text-orange-600 hover:border-orange-600 border-b-2 border-transparent transition">
                    <i class="bi bi-graph-up mr-2"></i>
                    Progres Perbaikan
                </a>
            </nav>
            <!-- Mobile Navigation Menu -->
            <div id="mobile-menu" class="md:hidden hidden absolute top-16 left-0 right-0 bg-white border-b border-gray-200 shadow-lg z-50">
                <nav class="px-2 pt-2 pb-3 space-y-1">
                    <a href="dashboard.php" class="nav-item active flex items-center px-3 py-2 text-sm font-medium text-orange-600 bg-orange-50 border-l-4 border-orange-600">
                        <i class="bi bi-house-door-fill mr-2"></i>
                        Dashboard
                    </a>
                    <a href="list_aspirasi.php" class="nav-item flex items-center px-3 py-2 text-sm font-medium text-gray-500 hover:text-orange-600 hover:bg-orange-50 border-l-4 border-transparent">
                        <i class="bi bi-list-check mr-2"></i>
                        List Aspirasi
                    </a>
                    <a href="histori-aspirasi.php" class="nav-item flex items-center px-3 py-2 text-sm font-medium text-gray-500 hover:text-orange-600 hover:bg-orange-50 border-l-4 border-transparent">
                        <i class="bi bi-clock-history mr-2"></i>
                        Histori Aspirasi
                    </a>
                    <a href="data-siswa.php" class="nav-item flex items-center px-3 py-2 text-sm font-medium text-gray-500 hover:text-orange-600 hover:bg-orange-50 border-l-4 border-transparent">
                        <i class="bi bi-people-fill mr-2"></i>
                        Data Siswa
                    </a>
                    <a href="daftarfeedback.php" class="nav-item flex items-center px-3 py-2 text-sm font-medium text-gray-500 hover:text-orange-600 hover:bg-orange-50 border-l-4 border-transparent">
                        <i class="bi bi-chat-dots-fill mr-2"></i>
                        Daftar Feedback
                    </a>
                    <a href="progresperbaikan.php" class="nav-item flex items-center px-3 py-2 text-sm font-medium text-gray-500 hover:text-orange-600 hover:bg-orange-50 border-l-4 border-transparent">
                        <i class="bi bi-graph-up mr-2"></i>
                        Progres Perbaikan
                    </a>
                </nav>
            </div>
        </div>
    </div>
</div>



<div class="max-w-4xl mx-auto p-6 lg:p-10">
    <div class="mb-10">
        <h1 class="text-2xl font-bold text-gray-800">Histori Aktivitas </h1>
        <p class="text-sm text-gray-500">Jejak aspirasi yang telah Anda sampaikan ke sekolah.</p>
    </div>

    <div class="relative timeline-line">
        <?php if (mysqli_num_rows($query) > 0) : ?>
            <?php while ($row = mysqli_fetch_assoc($query)) : ?>
                <div class="relative pl-12 mb-8">
                    <div class="absolute left-0 top-1 w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center z-10 border-4 border-white shadow-sm">
                        <i class="bi bi-check2-circle text-orange-600"></i>
                    </div>

                    <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-2 mb-3">
                            <span class="text-xs font-bold text-orange-500 uppercase tracking-wider">
                                <i class="bi bi-calendar3 mr-1"></i> 
                                <?= date('d M Y, H:i', strtotime($row[$dateField])) ?>
                            </span>
                            <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase 
                                <?= ($row['status'] == 'selesai') ? 'bg-green-100 text-green-600' : 'bg-blue-100 text-blue-600' ?>">
                                <?= $row['status'] ?>
                            </span>
                        </div>

                        <p class="text-gray-700 leading-relaxed">
                            <span class="font-bold text-gray-900"><?= htmlspecialchars($nama_user) ?></span> 
                            telah mengajukan aspirasi mengenai 
                            <span class="font-semibold text-orange-600">"<?= htmlspecialchars($row['sarana']) ?>"</span>.
                        </p>
                        
                        <div class="mt-3 p-3 bg-gray-50 rounded-xl text-sm text-gray-500 italic">
                            "<?= htmlspecialchars($row['deskripsi']) ?>"
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else : ?>
            <div class="text-center py-20">
                <i class="bi bi-journal-x text-5xl text-gray-200"></i>
                <p class="mt-4 text-gray-400">Belum ada riwayat aspirasi.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>