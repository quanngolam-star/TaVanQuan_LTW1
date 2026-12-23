# Lab 5: So sánh PDO với MySQL và SQLite

## Giống nhau
- Cùng dùng lớp PDO và các phương thức: new PDO, setAttribute, query, prepare, execute, fetch, fetchAll.
- Cùng xử lý lỗi bằng try...catch với PDO::ERRMODE_EXCEPTION.
- Cùng đóng kết nối bằng cách gán $conn = null.

## Khác nhau
- MySQL cần Database Server (phải Start MySQL), cần host, port, username, password.
  DSN: mysql:host=localhost;port=3306;dbname=...;charset=utf8mb4
- SQLite chỉ là một file (student_db.sqlite), không cần server, không cần tài khoản.
  DSN: sqlite:đường_dẫn_file
- SQLite tự tạo file nếu chưa có; MySQL phải tạo database trước.
- Kiểu dữ liệu SQLite đơn giản hơn (INTEGER, TEXT...), MySQL có nhiều kiểu hơn.