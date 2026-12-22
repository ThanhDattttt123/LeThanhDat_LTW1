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
# Thực hành Class & Object trong PHP (Câu D - Lab 3)

## 1. Khi nào nên sử dụng Function, khi nào nên sử dụng Class và Object trong PHP?
- **Sử dụng Function:** Phù hợp cho các tác vụ xử lý độc lập, đơn lẻ, không cần lưu trữ trạng thái dữ liệu phức tạp (ví dụ: định dạng tiền tệ `formatPrice()`, chuẩn hóa chuỗi, tính toán nhanh).
- **Sử dụng Class và Object:** Phù hợp khi mô hình hóa các thực thể thực tế có cả **dữ liệu (thuộc tính)** và **hành vi (phương thức)** gắn liền với nhau (ví dụ: Sinh viên, Sản phẩm, Đơn hàng, Người dùng), giúp quản lý dữ liệu có cấu trúc và mở rộng dự án lớn dễ dàng hơn.

## 2. Ý nghĩa của từ khóa `$this` trong lớp
- `$this` là biến giả (pseudo-variable) đại diện cho **chính đối tượng hiện tại** đang gọi phương thức hoặc truy cập thuộc tính bên trong lớp.
- Dùng để phân biệt thuộc tính của đối tượng (`$this->studentId`) với tham số cục bộ truyền vào hàm (`$studentId`).

## 3. Ý nghĩa của toán tử mũi tên 
- Toán tử `->` (Object Operator) dùng để **truy cập thuộc tính** hoặc **gọi phương thức** của một đối tượng (instance) được tạo từ Class (ví dụ: `$student->showInfo()`, `$this->scorePhp`).

## 4. Lợi ích của việc tái sử dụng phương thức (Method Reuse) trong OOP
- Tránh lặp lại mã nguồn khi thực hiện cùng một thao tác trên nhiều đối tượng khác nhau (ví dụ: gọi `$student->showInfo()` trong vòng lặp cho 10 sinh viên).
- Các phương thức bên trong lớp có thể gọi lại lẫn nhau (ví dụ: `getAverage()` gọi `getTotalScore()`, `getRank()` gọi `getAverage()`), giúp logic nhất quán và dễ chỉnh sửa khi công thức thay đổi.
# So sánh phương thức GET và POST trong PHP (Câu F - Lab 3)

## 1. Phân biệt cách thức truyền dữ liệu và vị trí dữ liệu
- **`GET`:** Dữ liệu được nối trực tiếp vào cuối URL dưới dạng chuỗi truy vấn (**URL / Query String**, sau dấu `?`, dạng `key=value&key2=value2`). Hiển thị rõ trên thanh địa chỉ của trình duyệt và lịch sử duyệt web.
- **`POST`:** Dữ liệu được đóng gói và gửi ẩn bên trong phần thân của yêu cầu HTTP (**Request Body**), không đính kèm trực tiếp lên thanh địa chỉ URL.

## 2. Trường hợp nên sử dụng GET và POST
- **Khi nào nên dùng `GET`:**
  - Truy vấn, tìm kiếm, lọc dữ liệu hoặc phân trang (ví dụ: `?page=2&keyword=laptop`).
  - Các thao tác an toàn (chỉ đọc dữ liệu, không làm thay đổi trạng thái hệ thống) và cần chia sẻ/lưu bookmark đường dẫn kèm tham số.
- **Khi nào nên dùng `POST`:**
  - Gửi biểu mẫu tạo mới, cập nhật hoặc xóa dữ liệu (đăng ký, đăng nhập, nhập thông tin sinh viên, thanh toán).
  - Gửi dữ liệu nhạy cảm (như mật khẩu) hoặc dữ liệu có kích thước lớn / tải tệp lên.