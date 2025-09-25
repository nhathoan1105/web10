<?php
function getAllDanhMuc($conn) {
    $sql = "SELECT * FROM tbl_category ORDER BY id DESC";
    return $conn->query($sql);
}

function insertDanhMuc($conn, $ten) {
    $ten = $conn->real_escape_string($ten);
    $sql = "INSERT INTO tbl_category (cat_name) VALUES ('$ten')";
    return $conn->query($sql);
}

function getDanhMucById($conn, $id) {
    $id = intval($id);
    $sql = "SELECT * FROM tbl_category WHERE id = $id";
    return $conn->query($sql);
}

function updateDanhMuc($conn, $id, $ten) {
    $id = intval($id);
    $ten = $conn->real_escape_string($ten);
    $sql = "UPDATE tbl_category SET cat_name='$ten' WHERE id=$id";
    return $conn->query($sql);
}

function deleteDanhMuc($conn, $id) {
    $id = intval($id);
    $sql = "DELETE FROM tbl_category WHERE id=$id";
    return $conn->query($sql);
}
?>
