# Task 02 — Database và PDO

- Trạng thái: Todo
- Phụ thuộc: [Task 01](01-review-lab-and-requirements.md)
- Kế hoạch chung: [Plan.md](../Plan.md)
- Danh sách: [README.md](README.md)

## Mục tiêu

Chuẩn bị database MySQL và lớp Model bằng hàm PDO.

## Điều kiện bắt đầu

Đọc [AGENT.md](../../AGENT.md), [coding_style.md](../../coding_style.md), [progress](../../docs/progress.md) và tài liệu liên quan. Hoàn thành các dependency trên trước khi thực hiện. Nếu thiếu đầu vào bắt buộc, ghi rõ ở phần kết quả thực tế.

## Phạm vi và file dự kiến

includes/DatabaseConnection.php, includes/DatabaseFunctions.php và SQL khởi tạo/export trong scripts/; không tạo framework hoặc trang CRUD.

Chỉ sửa phần cần cho mục tiêu task. Không thay cấu trúc lab hoặc thêm tính năng ngoài MVP.

## Checklist thực hiện

- [ ] Giữ cấu trúc lab; đối chiếu author, category, review với schema đã xác nhận ở task 01.
- [ ] Tạo bảng/khóa ngoại phù hợp và dữ liệu author/category dành cho kiểm thử; không ghi đè DB có sẵn hoặc dùng mật khẩu thật trong tài liệu.
- [ ] Tạo kết nối PDO dùng chung với utf8mb4, chế độ exception và fetch associative.
- [ ] Dùng prepare/execute với tham số; chuẩn bị hàm đọc author/category để form sử dụng.
- [ ] Lưu cách tạo database và export; dữ liệu kiểm thử phải phân biệt với dữ liệu thực.

## Kiểm thử

- [ ] Chạy kết nối với MySQL thật và truy vấn dữ liệu author/category.
- [ ] Thử lỗi kết nối: log phía server, không lộ mật khẩu/SQL trên giao diện.
- [ ] Kiểm tra khóa ngoại và import SQL vào database thử nghiệm riêng.
- [ ] Chạy lint cho PHP thay đổi theo coding_style.md; nếu không chạy được, ghi lý do và không ghi Pass.

## Tiêu chí hoàn thành

PDO kết nối được; schema và SQL khớp; có dữ liệu tham chiếu để kiểm thử và hướng dẫn chạy.

Chỉ chuyển Done khi có bằng chứng thực tế. Việc tạo file task không đáp ứng tiêu chí này.

## Kết quả thực tế

Chưa thực hiện.

- File đã thay đổi: chưa có.
- Kiểm tra đã chạy và kết quả: chưa có.
- Vấn đề còn tồn tại / đầu vào cần bổ sung: chưa đánh giá.
- Bước tiếp theo: thực hiện checklist sau khi đủ điều kiện.

## Tài liệu cần cập nhật

- [Task index](README.md): đồng bộ trạng thái.
- [Progress](../../docs/progress.md): chỉ đánh dấu chức năng thực sự hoàn thành.
- [Test log](../../docs/test-log.md): ghi dữ liệu thử, kết quả thực tế và phần chưa kiểm tra.
- [AI usage log](../../docs/ai-usage-log.md): ghi nội dung AI hỗ trợ và thay đổi đã giữ.
