<?php

include "koneksi.php";
include "controllers/mahasiswaController.php";

$controller = new mahasiswaController($koneksi);
$controller->index();

?>