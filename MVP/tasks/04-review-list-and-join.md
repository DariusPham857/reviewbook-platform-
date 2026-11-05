# Task 04 — Danh sách review và JOIN

- Trạng thái: Todo
- Phụ thuộc: [Task 02](02-database-and-pdo.md), [Task 03](03-layout-and-controller-flow.md)
- Kế hoạch chung: [Plan.md](../Plan.md)
- Danh sách: [README.md](README.md)

## Mục tiêu

Hiển thị danh sách review với tên reviewer và thể loại.

## Điều kiện bắt đầu

Đọc [AGENT.md](../../AGENT.md), [coding_style.md](../../coding_style.md), [progress](../../docs/progress.md) và tài liệu liên quan. Hoàn thành các dependency trên trước khi thực hiện. Nếu thiếu đầu vào bắt buộc, ghi rõ ở phần kết quả thực tế.

## Phạm vi và file dự kiến

index.php, Model và template danh sách; chưa thêm form ghi dữ liệu.

Chỉ sửa phần cần cho mục tiêu task. Không thay cấu trúc lab hoặc thêm tính năng ngoài MVP.

## Checklist thực hiện

- [ ] Tạo findAllReviews($pdo), trả mảng associative hoặc [] khi rỗng.
- [ ] SELECT cột cụ thể; JOIN author/category, alias author_name và category_name.
- [ ] Controller lấy dữ liệu rồi truyền $reviews cho template.
- [ ] Hiển thị title, rating, thông tin JOIN và liên kết chi tiết; escape dữ liệu động.
- [ ] Thêm trạng thái chưa có review; chỉ hiển thị ảnh khi chức năng ảnh ở task 10 đã sẵn sàng.

## Kiểm thử

- [ ] Dùng dữ liệu thật để đối chiếu title, author_name và category_name với DB.
- [ ] Kiểm tra bảng review rỗng và nội dung chứa ký tự HTML.
- [ ] Chạy lint PHP và kiểm tra giao diện bằng trình duyệt.
- [ ] Chạy lint cho PHP thay đổi theo coding_style.md; nếu không chạy được, ghi lý do và không ghi Pass.

## Tiêu chí hoàn thành

Danh sách hiển thị đúng dữ liệu JOIN và trạng thái rỗng, không warning.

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
