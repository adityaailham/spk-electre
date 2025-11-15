<?php
// Memuat header yang berisi pengecekan session dan navbar
require_once 'templates/header.php';
require_once 'config/Database.php';

// Inisialisasi koneksi database
$database = new Database();
$db = $database->getConnection();

// Router sederhana
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

switch ($page) {
    case 'alternatif':
        require_once 'pages/alternatif.php';
        break;
    case 'kriteria':
        require_once 'pages/kriteria.php';
        break;
    case 'penilaian':
        require_once 'pages/penilaian.php';
        break;
    case 'perhitungan':
        require_once 'pages/perhitungan.php';
        break;
    case 'hasil':
        require_once 'pages/hasil.php';
        break;
    default:
        require_once 'pages/home.php';
        break;
}

// Memuat footer
require_once 'templates/footer.php';
?>