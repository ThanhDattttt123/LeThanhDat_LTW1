<?php
require __DIR__ . "/includes/header.php";
require_once __DIR__ . "/functions/common.php";

// Danh sách 1: Laptop (10 sản phẩm)
$products_C1 = [
    ["id" => "LT001", "proname" => "Dell Inspiron 15", "quantity" => 10, "price" => 16500000],
    ["id" => "LT002", "proname" => "HP Pavilion 14", "quantity" => 8, "price" => 17200000],
    ["id" => "LT003", "proname" => "Asus Vivobook 15", "quantity" => 12, "price" => 14900000],
    ["id" => "LT004", "proname" => "Lenovo IdeaPad Slim 5", "quantity" => 7, "price" => 18500000],
    ["id" => "LT005", "proname" => "Acer Aspire 7", "quantity" => 9, "price" => 15800000],
    ["id" => "LT006", "proname" => "MacBook Air M2", "quantity" => 5, "price" => 24500000],
    ["id" => "LT007", "proname" => "MSI Modern 14", "quantity" => 11, "price" => 13900000],
    ["id" => "LT008", "proname" => "Dell Vostro 3520", "quantity" => 6, "price" => 16200000],
    ["id" => "LT009", "proname" => "Asus Zenbook 14 OLED", "quantity" => 4, "price" => 22900000],
    ["id" => "LT010", "proname" => "Lenovo ThinkPad E14", "quantity" => 6, "price" => 20500000],
];

// Danh sách 2: Phụ kiện máy tính (10 sản phẩm)
$products_C2 = [
    ["id" => "PK001", "proname" => "Chuột Logitech M331", "quantity" => 30, "price" => 320000],
    ["id" => "PK002", "proname" => "Bàn phím DareU EK87", "quantity" => 20, "price" => 690000],
    ["id" => "PK003", "proname" => "Tai nghe HyperX Cloud Stinger", "quantity" => 15, "price" => 990000],
    ["id" => "PK004", "proname" => "Lót chuột Logitech cỡ lớn", "quantity" => 40, "price" => 150000],
    ["id" => "PK005", "proname" => "USB Kingston 64GB", "quantity" => 35, "price" => 180000],
    ["id" => "PK006", "proname" => "Ổ cứng SSD Samsung 500GB", "quantity" => 12, "price" => 1350000],
    ["id" => "PK007", "proname" => "Cáp chuyển Type-C sang HDMI", "quantity" => 25, "price" => 250000],
    ["id" => "PK008", "proname" => "Webcam Logitech C270", "quantity" => 10, "price" => 590000],
    ["id" => "PK009", "proname" => "Đế tản nhiệt Laptop Cooler Master", "quantity" => 18, "price" => 420000],
    ["id" => "PK010", "proname" => "Balo chống sốc Laptop 15.6 inch", "quantity" => 22, "price" => 380000],
];
?>

<main class="container my-5">
    <section class="mb-5">
        <?php showProductTable($products_C1, "Danh sách Laptop (Định dạng mặc định)"); ?>
    </section>

    <section class="mb-5">
        <?php showProductTable($products_C2, "Danh sách Phụ kiện máy tính (Đơn vị VNĐ, 2 số thập phân)", "VNĐ", 2); ?>
    </section>

    <section class="mb-5">
        <h2>Giới thiệu hệ thống quản lý sản phẩm</h2>
        <p>Giao diện trên sử dụng hàm dùng chung <code>showProductTable()</code> kết hợp với các hàm định dạng tiền tệ và tính tổng số lượng để hiển thị dữ liệu từ mảng hai chiều trong PHP.</p>
    </section>
</main>

<?php require __DIR__ . "/includes/footer.php"; ?>