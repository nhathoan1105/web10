<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?php echo isset($product) ? "✏️ Sửa Sản Phẩm" : "➕ Thêm Sản Phẩm"; ?></title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center text-success">
        <?php echo isset($product) ? "✏️ Sửa Sản Phẩm" : "➕ Thêm Sản Phẩm"; ?>
    </h2>

    <form method="POST" enctype="multipart/form-data" class="mt-4">
        <div class="form-group">
            <label for="prod_name">Tên sản phẩm</label>
            <input type="text" class="form-control" id="prod_name" name="prod_name" 
                   value="<?php echo isset($product) ? htmlspecialchars($product['prod_name']) : ""; ?>" required>
        </div>

        <div class="form-group">
            <label for="description">Mô tả</label>
            <textarea class="form-control" id="description" name="description" rows="4" required><?php 
                echo isset($product) ? htmlspecialchars($product['description']) : ""; 
            ?></textarea>
        </div>

        <div class="form-group">
            <label for="price">Giá (VNĐ)</label>
            <input type="number" class="form-control" id="price" name="price" min="0" step="1000"
                   value="<?php echo isset($product) ? $product['price'] : ""; ?>" required>
        </div>

        <div class="form-group">
            <label for="id_cat">Danh mục</label>
            <select class="form-control" id="id_cat" name="id_cat" required>
                <option value="">-- Chọn danh mục --</option>
                <?php foreach ($cats as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>" 
                        <?php if (isset($product) && $product['id_cat'] == $cat['id']) echo "selected"; ?>>
                        <?php echo htmlspecialchars($cat['cat_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="image">Ảnh sản phẩm</label>
            <input type="file" class="form-control-file" id="image" name="image">
            <?php if (isset($product) && !empty($product['image'])): ?>
                <div class="mt-2">
                    <img src="../uploads/<?php echo $product['image']; ?>" alt="Ảnh sản phẩm" 
                         style="max-width:150px; border-radius:5px;">
                </div>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn btn-primary"><?php echo isset($product) ? "Cập nhật" : "Thêm"; ?></button>
        <a href="../viewer/index.php" class="btn btn-secondary">Quay lại</a>
    </form>
</div>
</body>
</html>
