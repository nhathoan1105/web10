<?php
include "../config.php";
include "../module/db_danhmuc.php";

if (!isset($_GET['id'])) {
    header("Location: ../viewer/index.php");
    exit;
}

$id = intval($_GET['id']);

// Xóa danh mục
if (deleteDanhMuc($conn, $id)) {
    // Reset ID liên tục
    $conn->query("SET @count = 0");
    $conn->query("UPDATE tbl_category SET id = (@count:= @count + 1) ORDER BY id ASC");
    $conn->query("ALTER TABLE tbl_category AUTO_INCREMENT = 1");

    echo "<script>alert('Xóa danh mục thành công và reset ID!'); window.location='../viewer/index.php';</script>";
} else {
    echo "<script>alert('Xóa danh mục thất bại!'); window.location='../viewer/index.php';</script>";
}
?>
