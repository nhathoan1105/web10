<?php
include "../config.php";
include "../module/db_danhmuc.php";
include "../module/db_sanpham.php";

$danhmuc = getAllDanhMuc($conn);
$sanpham = getAllSanPham($conn);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Quản Lý Hàng Hóa</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css">
<style>
    body { background-color: #f8f9fa; }
    .product-img { max-width: 100px; height: auto; border-radius: 5px; }
</style>
</head>
<body>
<div class="container mt-4">
    <div class="text-center mb-4">
        <h1>📦 Quản Lý Hàng Hóa</h1>
        <a href="../controller/themdm.php" class="btn btn-info">➕ Thêm Danh Mục</a>
        <a href="../controller/themsp.php" class="btn btn-success">➕ Thêm Sản Phẩm</a>
    </div>

    <!-- Danh mục -->
    <div class="card mb-4">
        <div class="card-header bg-info text-white">
            📂 Danh mục
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tên danh mục</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($danhmuc && $danhmuc->num_rows > 0): ?>
                        <?php while ($row = $danhmuc->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['cat_name']); ?></td>
                            <td>
                                <a href="../controller/suadm.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Sửa</a>
                                <a href="../controller/xoadm.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa danh mục này?');">Xóa</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="3" class="text-center text-muted">Chưa có danh mục</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Sản phẩm -->
    <div class="card">
        <div class="card-header bg-success text-white">
            🛒 Sản phẩm
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Ảnh</th>
                        <th>Tên sản phẩm</th>
                        <th>Mô tả</th>
                        <th>Giá</th>
                        <th>Danh mục</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($sanpham && $sanpham->num_rows > 0): ?>
                        <?php while ($row = $sanpham->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td>
                                <?php if (!empty($row['image'])): ?>
                                    <img src="../uploads/<?php echo $row['image']; ?>" class="product-img">
                                <?php else: ?>
                                    Không có ảnh
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($row['prod_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['description']); ?></td>
                            <td><?php echo number_format($row['price'], 0, ',', '.') ?> đ</td>
                            <td><?php echo htmlspecialchars($row['cat_name']); ?></td>
                            <td>
                                <a href="../controller/suasp.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Sửa</a>
                                <a href="../controller/xoasp.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?');">Xóa</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="text-center text-muted">Chưa có sản phẩm</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
