<?php
include "../config.php";
include "../module/db_sanpham.php";
include "../module/db_danhmuc.php";

if (!isset($_GET['id'])) {
    header("Location: ../viewer/index.php");
    exit;
}

$id = intval($_GET['id']);
$res = getSanPhamById($conn, $id);
$product = $res->fetch_assoc();

$cats = getAllDanhMuc($conn);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sửa tên biến cho khớp với form
    $prod_name   = $_POST['prod_name'];
    $description = $_POST['description'];
    $price       = $_POST['price'];
    $id_cat      = $_POST['id_cat'];

    $imageName = $product['image']; // giữ ảnh cũ nếu không upload ảnh mới
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $imageName = time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/" . $imageName);
    }

    if (updateSanPham($conn, $id, $prod_name, $description, $price, $id_cat, $imageName)) {
        echo "<script>alert('Cập nhật sản phẩm thành công!'); window.location='../viewer/index.php';</script>";
    } else {
        echo "Lỗi: " . $conn->error;
    }
}

include "../viewer/form_sanpham.php";
?>
