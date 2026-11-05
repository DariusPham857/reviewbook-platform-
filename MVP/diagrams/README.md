# Use case diagram — Bookblog MVP

- [Editable draw.io source](bookblog-use-case.drawio)
- [PNG preview](bookblog-use-case.png)
- Source of scope: [MVC plan](../Plan.md).

Actor Người dùng thực hiện xem danh sách, xem chi tiết, thêm, sửa, xóa review và gửi liên hệ. Dịch vụ email là actor hỗ trợ gửi thư tới admin. Chưa có đăng nhập/phân quyền trong MVP; không tách vai trò quản trị CRUD khi plan chưa yêu cầu.

Ảnh nằm trong mục tiêu thêm/sửa review. Validation, PDO và CSRF là chi tiết triển khai, không phải mục tiêu use case độc lập. Các đường nối là UML association không hướng; không biểu diễn thứ tự xử lý.

Đây là mô hình chức năng dự kiến, không xác nhận phần mềm đã triển khai. PNG là bản xem trước cục bộ từ hình học/nhãn của XML, không phải native draw.io export: máy chưa có draw.io CLI và viewer.diagrams.net bị chặn mạng. Mở file .drawio trong diagrams.net để chỉnh sửa hoặc xuất chính thức.

Có thể tạo lại preview trên Windows bằng `python render_preview.py` trong thư mục này (cần Pillow và font Arial của Windows).
