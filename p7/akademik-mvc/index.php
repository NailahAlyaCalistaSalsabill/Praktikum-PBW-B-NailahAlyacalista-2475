<?php
include "koneksi.php";
include "controllers/mahasiswaController.php";

// 1. Bagian ambil controller & action dari URL
$controller = $_GET['controller'] ?? 'mahasiswa';
$action     = $_GET['action'] ?? 'index';

// 2. Bagian bikin objek controller (misal: $mhsController = new mahasiswaController($koneksi);)
$mhsController = new mahasiswaController($koneksi);

// 3. TARUH DI SINI (menggantikan pemanggilan $mhsController->$action(); yang polos)
if (method_exists($mhsController, $action)) {
    $mhsController->$action();
} else {
    http_response_code(404);
    echo "404 - Action tidak ditemukan";
}