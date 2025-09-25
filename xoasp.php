<?php
include "../config.php";
include "../module/db_sanpham.php";

if (!isset($_GET['id'])) {
    header("Location: ../viewer/index.php");
    exit;
}

$id = intval($_GET['id']);

// Xóa sản phẩm
if (deleteSanPham($conn, $id)) {
    // Reset ID liên tục
    $conn->query("SET @count = 0");
    $conn->query("UPDATE tbl_product SET id = (@count:= @count + 1) ORDER BY id ASC");
    $conn->query("ALTER TABLE tbl_product AUTO_INCREMENT = 1");

    echo "<script>alert('Xóa sản phẩm thành công và reset ID!'); window.location='../viewer/index.php';</script>";
} else {
    echo "<script>alert('Xóa sản phẩm thất bại!'); window.location='../viewer/index.php';</script>";
}
?>
