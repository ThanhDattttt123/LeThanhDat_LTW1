<?php require __DIR__ . "/includes/header.php"; ?>

<main class="container my-4">
    <section class="section-block">
        <h3>Chào mừng đến với Website PHP - Lab 3</h3>
        <p>Đây là trang chủ thực hành kỹ thuật tách giao diện thành các phần dùng chung (Header, Footer) bằng PHP kết hợp với Bootstrap 5 để xây dựng bố cục responsive nhanh chóng và gọn gàng.</p>
    </section>

    <section class="section-block">
        <h3>Tổ chức mã nguồn theo module</h3>
        <p>Việc tách riêng thanh điều hướng vào <code>includes/header.php</code> và chân trang vào <code>includes/footer.php</code> giúp tránh lặp lại mã HTML ở nhiều trang và dễ dàng bảo trì khi cần chỉnh sửa giao diện.</p>
    </section>

    <section class="section-block">
        <h3>Sử dụng hằng số <code>__DIR__</code> trong PHP</h3>
        <p>Hằng số <code>__DIR__</code> trả về đường dẫn tuyệt đối của thư mục chứa tệp hiện tại, giúp các lệnh <code>require</code> hoặc <code>include</code> luôn hoạt động chính xác ngay cả khi gọi từ các thư mục con khác nhau.</p>
    </section>
</main>

<?php require __DIR__ . "/includes/footer.php"; ?>