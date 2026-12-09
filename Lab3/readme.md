# Tìm hiểu các lệnh nhúng file trong PHP (Lab 3)

## 1. Bảng so sánh tổng quan

| Lệnh | Khi file tồn tại | Khi file KHÔNG tồn tại | Khi nhúng cùng một file nhiều lần |
| :--- | :--- | :--- | :--- |
| `include` | Nhúng và thực thi nội dung file bình thường. | Phát sinh cảnh báo **Warning**, chương trình **vẫn tiếp tục chạy** các dòng code phía sau. | Nhúng lại toàn bộ nội dung file thêm một lần nữa (có thể gây trùng giao diện hoặc lỗi khai báo lại hàm/biến). |
| `require` | Nhúng và thực thi nội dung file bình thường. | Phát sinh lỗi nghiêm trọng **Fatal error**, chương trình **dừng ngay lập tức**. | Nhúng lại toàn bộ nội dung file thêm một lần nữa. |
| `include_once` | Nhúng file nếu trước đó chưa được nhúng. | Phát sinh cảnh báo **Warning**, chương trình **vẫn tiếp tục chạy**. | Chỉ nhúng **duy nhất 1 lần**, các lần gọi sau sẽ bị PHP bỏ qua. |
| `require_once` | Nhúng file nếu trước đó chưa được nhúng. | Phát sinh lỗi nghiêm trọng **Fatal error**, chương trình **dừng ngay lập tức**. | Chỉ nhúng **duy nhất 1 lần**, các lần gọi sau sẽ bị PHP bỏ qua. |

## 2. Nhận xét và ứng dụng thực tế
- **`require` / `require_once`**: Dùng cho các thành phần bắt buộc phải có để trang hoạt động đúng (ví dụ: file cấu hình, kết nối CSDL, `header.php`, `footer.php`). Nếu thiếu file, trang nên dừng lại thay vì hiển thị giao diện bị vỡ.
- **`include` / `include_once`**: Dùng cho các thành phần phụ (ví dụ: banner quảng cáo, widget phụ) mà nếu thiếu thì trang chính vẫn có thể hoạt động bình thường.
- **Hậu tố `_once`**: Nên dùng cho các file chứa hàm (`functions.php`) hoặc class để tránh lỗi `Cannot redeclare function/class` nếu vô tình gọi nhúng nhiều lần.
# Tìm hiểu Function trong PHP (Câu C - Lab 3)

## 1. Mục đích và lợi ích của Function
- **Tái sử dụng mã nguồn:** Viết một lần và gọi lại ở nhiều nơi mà không phải sao chép lặp lại đoạn code giống nhau.
- **Dễ bảo trì và nâng cấp:** Khi cần thay đổi logic xử lý (ví dụ đổi định dạng tiền tệ), chỉ cần sửa tại một hàm duy nhất.
- **Tổ chức code rõ ràng:** Chia chương trình lớn thành các khối chức năng nhỏ, dễ đọc và dễ kiểm lỗi.

## 2. Các loại Function đã sử dụng
- **Hàm có sẵn của PHP (Built-in functions):** `number_format()`, `date()`.
- **Hàm tự định nghĩa (User-defined functions):** `formatPrice()`, `getTotalQuantity()`, `getTotalPrice()`, `showProductTable()`.
  - Hàm có giá trị trả về (`return`): `formatPrice()`, `getTotalQuantity()`, `getTotalPrice()`.
  - Hàm thực thi hiển thị trực tiếp (`echo`, không `return`): `showProductTable()`.

## 3. Phân biệt Parameter và Argument
- **Parameter (Tham số hình thức):** Là biến được khai báo trong phần định nghĩa hàm. Ví dụ: `$price`, `$currency`, `$decimals` trong `function formatPrice($price, $currency = "đ", $decimals = 0)`.
- **Argument (Đối số thực tế):** Là giá trị cụ thể được truyền vào khi gọi hàm. Ví dụ: `$product['price']`, `"VNĐ"`, `2` trong `formatPrice($product['price'], "VNĐ", 2)`.

## 4. Hàm sử dụng tham số mặc định (Default Parameter)
- **`formatPrice($price, $currency = "đ", $decimals = 0)`**: Nếu không truyền `$currency` và `$decimals`, hàm tự động dùng `"đ"` và `0` chữ số thập phân.
- **`showProductTable($products, $tableTitle, $currency = "đ", $decimals = 0)`**: Cho phép gọi hàm với 2 tham số cơ bản như ban đầu hoặc truyền thêm đơn vị tiền tệ và số chữ số thập phân khi cần tùy chỉnh.

## 5. Phân biệt `return` và `echo`
- **`return`:** Trả kết quả về cho nơi gọi hàm để tiếp tục tính toán, gán biến hoặc định dạng tiếp, đồng thời kết thúc thực thi hàm tại dòng đó.
- **`echo`:** Xuất trực tiếp nội dung chuỗi/HTML ra trình duyệt, không trả về giá trị để tái sử dụng trong biểu thức khác.

## 6. Lợi ích của việc tổ chức các hàm dùng chung trong file riêng (`functions/common.php`)
- Tách biệt phần xử lý logic (PHP functions) khỏi phần giao diện hiển thị (HTML/Bootstrap).
- Nhiều trang (`index.php`, `about.php`, ...) có thể dùng chung bộ hàm chỉ bằng một dòng `require_once`.
- Tránh xung đột hoặc trùng lặp code khi dự án mở rộng thêm nhiều trang chức năng.