<?php
include "../config.php";
include "../module/db_danhmuc.php";

if (!isset($_GET['id'])) {
    header("Location: ../viewer/index.php");
    exit;
}

$id = intval($_GET['id']);

// Lấy dữ liệu danh mục hiện tại
$res = getDanhMucById($conn, $id);
if ($res && $res->num_rows > 0) {
    $danhmuc = $res->fetch_assoc();
} else {
    echo "<script>alert('Danh mục không tồn tại!'); window.location='../viewer/index.php';</script>";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['cat_name']) && !empty($_POST['cat_name'])) {
        $cat_name = $_POST['cat_name'];

        if (updateDanhMuc($conn, $id, $cat_name)) {
            echo "<script>alert('Cập nhật danh mục thành công!'); window.location='../viewer/index.php';</script>";
            exit;
        } else {
            echo "<script>alert('Cập nhật thất bại: " . $conn->error . "');</script>";
        }
    } else {
        echo "<script>alert('Tên danh mục không được để trống!');</script>";
    }
}

include "../viewer/form_danhmuc.php";
?>
