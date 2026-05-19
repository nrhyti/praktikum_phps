<?php

if (isset($_GET["page"])) {
    $page = $_GET["page"];
} else {
    $page = "";
}

switch ($page) {
    case "";
    case "dashboard":
        include "pages/kategori/dashboard.php";
        break;
    case "barang":
        include "pages/barang/index.php";
        break;
    case "barangtambah":
        include "pages/barang/tambah.php";
        break;
    case "barangtambahproses":
        include "pages/barang/proses_tambah.php";
        break;
    default:
        include "pages/index.php";
}