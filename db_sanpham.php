<?php
function getAllSanPham($conn) {
    $sql = "SELECT p.*, c.cat_name 
            FROM tbl_product p 
            LEFT JOIN tbl_category c ON p.id_cat = c.id
            ORDER BY p.id DESC";
    return $conn->query($sql);
}

function getSanPhamById($conn, $id) {
    $id = intval($id);
    $sql = "SELECT * FROM tbl_product WHERE id=$id";
    return $conn->query($sql);
}

function getSanPhamByDanhMuc($conn, $id_dm) {
    $id_dm = intval($id_dm);
    $sql = "SELECT * FROM tbl_product WHERE id_cat=$id_dm ORDER BY id DESC";
    return $conn->query($sql);
}

function insertSanPham($conn, $ten, $mota, $gia, $id_cat, $imageName) {
    $ten = $conn->real_escape_string($ten);
    $mota = $conn->real_escape_string($mota);
    $gia = floatval($gia);
    $id_cat = intval($id_cat);
    $imageName = $conn->real_escape_string($imageName);

    $stmt = $conn->prepare("INSERT INTO tbl_product (prod_name, description, price, id_cat, image) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdis", $ten, $mota, $gia, $id_cat, $imageName);
    return $stmt->execute();
}

function updateSanPham($conn, $id, $ten, $mota, $gia, $id_cat, $imageName) {
    $ten = $conn->real_escape_string($ten);
    $mota = $conn->real_escape_string($mota);
    $gia = floatval($gia);
    $id_cat = intval($id_cat);
    $id = intval($id);
    $imageName = $conn->real_escape_string($imageName);

    $stmt = $conn->prepare("UPDATE tbl_product SET prod_name=?, description=?, price=?, id_cat=?, image=? WHERE id=?");
    $stmt->bind_param("ssdisi", $ten, $mota, $gia, $id_cat, $imageName, $id);
    return $stmt->execute();
}

function deleteSanPham($conn, $id) {
    $sql = "DELETE FROM tbl_product WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("i", $id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }
    return false;
}
?>
