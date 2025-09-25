<?php
include "../config.php";
include "../module/db_danhmuc.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ten = $_POST['cat_name']; // sửa đây
    insertDanhMuc($conn, $ten);
    header("Location: ../viewer/index.php");
    exit;
}

include "../viewer/form_danhmuc.php";
?>
