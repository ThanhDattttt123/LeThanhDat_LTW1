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