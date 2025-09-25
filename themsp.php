<?php
include "../config.php";
include "../module/db_sanpham.php";
include "../module/db_danhmuc.php";

$cats = getAllDanhMuc($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ten = $_POST['prod_name'];
    $mota = $_POST['description'];
    $gia = $_POST['price'];
    $id_cat = $_POST['id_cat'];

    $imageName = "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $imageName = time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/" . $imageName);
    }

    insertSanPham($conn, $ten, $mota, $gia, $id_cat, $imageName);
    header("Location: ../viewer/index.php");
}
include "../viewer/form_sanpham.php";
?>
