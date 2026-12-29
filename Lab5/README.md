# Lab 5 - Kết nối và truy vấn cơ sở dữ liệu với PDO

## So sánh PDO với MySQL và SQLite
- **Giống nhau**: Cùng dùng `new PDO(...)`, `ERRMODE_EXCEPTION`, prepared statements (`prepare`/`execute`), `fetchAll(PDO::FETCH_ASSOC)` và đóng kết nối bằng `= null`.
- **Khác nhau**:
  - **SQLite**: Lưu dữ liệu trong 1 file cục bộ (`testPDO/data/student_db.sqlite`), không cần chạy Database Server riêng, không cần `host`/`port`/`username`/`password`.
  - **MySQL**: Kết nối qua server (`mysql:host=...;dbname=...`), có quản lý user/phân quyền và phù hợp hơn cho nhiều kết nối đồng thời.

## Đã kiểm tra
- `test-pdo2.php`: Kết nối SQLite thành công và trả về 5 sinh viên (`SV001`–`SV005`).
- Driver PDO khả dụng: `mysql`, `sqlite`.