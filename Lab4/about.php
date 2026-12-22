<?php require __DIR__ . "/includes/header.php"; ?>

<main class="container my-4">
    <div class="p-4 bg-light rounded-3 border">
        <h2>Giới thiệu Website</h2>
        <p class="lead">Trang <code>about.php</code> tái sử dụng hoàn toàn phần Header và Footer từ thư mục <code>includes/</code>.</p>
        <hr>
        <p>Khi bạn chỉnh sửa một dòng chữ bất kỳ trong <code>header.php</code> hoặc <code>footer.php</code>, thay đổi đó sẽ tự động cập nhật đồng bộ trên cả <strong>Trang chủ (index.php)</strong> và <strong>Trang giới thiệu (about.php)</strong>.</p>
        <a href="index.php" class="btn btn-primary">Quay lại Trang chủ</a>
    </div>
</main>

<?php require __DIR__ . "/includes/footer.php"; ?>