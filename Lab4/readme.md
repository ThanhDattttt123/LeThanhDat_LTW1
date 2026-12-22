# Lab 4 - PHP & MySQL (CRUD Sinh viên)

## 1. Phân biệt MySQL và phpMyAdmin
* **MySQL:** Hệ quản trị cơ sở dữ liệu quan hệ (RDBMS) dùng để lưu trữ, truy vấn và quản lý dữ liệu bằng ngôn ngữ SQL.
* **phpMyAdmin:** Ứng dụng web viết bằng PHP chạy trên trình duyệt, đóng vai trò giao diện đồ họa (GUI) giúp thao tác với MySQL dễ dàng hơn (tạo database/table, chạy SQL, import/export) mà không cần gõ lệnh terminal.

## 2. Phân biệt Database, Table, Record và Field
* **Database (Cơ sở dữ liệu):** Tập hợp có tổ chức các bảng dữ liệu và đối tượng liên quan (ví dụ: `lethanhdat_mydb1`).
* **Table (Bảng):** Cấu trúc lưu dữ liệu theo hàng và cột cho một chủ đề cụ thể (ví dụ: bảng `students`).
* **Record (Bản ghi / Hàng):** Một dòng dữ liệu hoàn chỉnh đại diện cho một đối tượng cụ thể (ví dụ: thông tin của 1 sinh viên).
* **Field (Trường / Cột):** Một thuộc tính hoặc thành phần thông tin của bản ghi (ví dụ: `id`, `studentcode`, `fullname`, `phone`, `gender`).

## 3. Giải thích PRIMARY KEY, AUTO_INCREMENT và UNIQUE
* **PRIMARY KEY (Khóa chính):** Cột hoặc nhóm cột xác định duy nhất từng bản ghi trong bảng, không nhận giá trị `NULL` và mỗi bảng chỉ có một khóa chính.
* **AUTO_INCREMENT (Tự động tăng):** Thuộc tính giúp cơ sở dữ liệu tự động tăng giá trị số nguyên (thường là `+1`) cho các bản ghi mới khi không truyền giá trị tường minh.
* **UNIQUE (Ràng buộc duy nhất):** Đảm bảo mọi giá trị trong cột (hoặc tổ hợp cột) đều khác nhau giữa các bản ghi, tránh trùng lặp dữ liệu (ví dụ: mã sinh viên).

## 4. Phân biệt MySQLi Procedural và MySQLi Object-Oriented
* **MySQLi Procedural:** Sử dụng các hàm rời rạc và truyền biến kết nối `$conn` vào từng hàm (ví dụ: `mysqli_connect()`, `mysqli_query($conn, $sql)`).
* **MySQLi Object-Oriented:** Sử dụng đối tượng `mysqli` và gọi phương thức trực tiếp trên đối tượng đó (ví dụ: `$conn = new mysqli(...)`, `$conn->prepare($sql)`).

## 5. Phân biệt `fetch_assoc()` và `fetch_all()`
* **`fetch_assoc()`:** Lấy **một dòng** dữ liệu tiếp theo trong tập kết quả dưới dạng mảng kết hợp (key là tên cột). Thường dùng trong vòng lặp `while` để duyệt từng dòng.
* **`fetch_all()`:** Lấy **toàn bộ các dòng** còn lại trong tập kết quả cùng lúc thành một mảng lớn (mặc định trả về mảng các mảng chỉ mục hoặc mảng kết hợp tùy tham số truyền vào như `MYSQLI_ASSOC`).

## 6. Mục đích của Export và Import cơ sở dữ liệu
* **Export (Xuất dữ liệu):** Sao lưu cấu trúc bảng và dữ liệu ra file (thường là `.sql`) để lưu trữ dự phòng, nộp bài hoặc chuyển sang máy/máy chủ khác.
* **Import (Nhập dữ liệu):** Khôi phục hoặc nạp cấu trúc bảng và dữ liệu từ file có sẵn vào cơ sở dữ liệu hiện tại, giúp đồng bộ môi trường làm việc nhanh chóng.

## 7. Cập nhật mã nguồn lên GitHub
1. Kiểm tra trạng thái file thay đổi: `git status`
2. Đưa file vào staging area: `git add .`
3. Tạo commit ghi nhận thay đổi: `git commit -m "Complete Lab 4 CRUD and README"`
4. Đẩy code lên remote repository: `git push`