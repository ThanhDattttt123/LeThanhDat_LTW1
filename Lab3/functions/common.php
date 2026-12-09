<?php
/**
 * Định dạng tiền tệ
 * Tham số mặc định: $currency = "đ", $decimals = 0
 *
 * @param float|int $price
 * @param string $currency
 * @param int $decimals
 * @return string
 */
function formatPrice($price, $currency = "đ", $decimals = 0)
{
    return number_format($price, $decimals, ",", ".") . " " . $currency;
}

/**
 * Tính tổng số lượng sản phẩm
 *
 * @param array $products Mảng chứa danh sách sản phẩm
 * @return int Trả về tổng số lượng sản phẩm trong danh sách
 */
function getTotalQuantity($products)
{
    $total = 0;
    foreach ($products as $product) {
        $total += $product['quantity'];
    }
    return $total;
}

/**
 * Tính tổng giá nhập của tất cả sản phẩm (Số lượng * Giá nhập)
 *
 * @param array $products Mảng chứa danh sách sản phẩm
 * @return float|int
 */
function getTotalPrice($products)
{
    $total = 0;
    foreach ($products as $product) {
        $total += $product['quantity'] * $product['price'];
    }
    return $total;
}

/**
 * Hiển thị danh sách sản phẩm theo dạng bảng
 *
 * @param array $products Danh sách sản phẩm
 * @param string $tableTitle Tiêu đề bảng
 * @param string $currency Đơn vị tiền tệ (mặc định "đ")
 * @param int $decimals Số chữ số thập phân (mặc định 0)
 * @return void
 */
function showProductTable($products, $tableTitle, $currency = "đ", $decimals = 0)
{
    echo "<h3 class='mt-4 mb-3'>{$tableTitle}</h3>";
    echo "<table class='table table-bordered table-hover table-striped align-middle'>";
    echo "
        <thead class='table-dark'>
            <tr>
                <th width='60'>STT</th>
                <th width='120'>Mã SP</th>
                <th>Tên sản phẩm</th>
                <th width='120' class='text-center'>Số lượng</th>
                <th width='180' class='text-end'>Giá nhập</th>
            </tr>
        </thead>
        <tbody>
    ";

    foreach ($products as $key => $product) {
        echo "<tr>";
        echo "<td>" . ($key + 1) . "</td>";
        echo "<td>{$product['id']}</td>";
        echo "<td>{$product['proname']}</td>";
        echo "<td class='text-center'>{$product['quantity']}</td>";
        echo "<td class='text-end'>" . formatPrice($product['price'], $currency, $decimals) . "</td>";
        echo "</tr>";
    }

    echo "
        </tbody>
        <tfoot class='table-warning fw-bold'>
            <tr>
                <td colspan='3' class='text-end'>Tổng cộng</td>
                <td class='text-center'>" . getTotalQuantity($products) . "</td>
                <td class='text-end'>" . formatPrice(getTotalPrice($products), $currency, $decimals) . "</td>
            </tr>
        </tfoot>
    ";
    echo "</table>";
}