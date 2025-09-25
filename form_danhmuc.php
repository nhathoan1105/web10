<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?php echo isset($danhmuc) ? "✏️ Sửa Danh Mục" : "➕ Thêm Danh Mục"; ?></title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center text-info"><?php echo isset($danhmuc) ? "✏️ Sửa Danh Mục" : "➕ Thêm Danh Mục"; ?></h2>
    <form method="POST" class="mt-4">
        <div class="form-group">
            <label for="cat_name">Tên danh mục</label>
            <input type="text" class="form-control" id="cat_name" name="cat_name"
                   value="<?php echo isset($danhmuc['cat_name']) ? htmlspecialchars($danhmuc['cat_name']) : ''; ?>" required>
        </div>
        <button type="submit" class="btn btn-primary"><?php echo isset($danhmuc) ? "Cập nhật" : "Lưu"; ?></button>
        <a href="../viewer/index.php" class="btn btn-secondary">Quay lại</a>
    </form>
</div>
</body>
</html>
