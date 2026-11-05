# Task 06 — Form dùng chung, validation và CSRF

- Trạng thái: Todo
- Phụ thuộc: [Task 02](02-database-and-pdo.md), [Task 03](03-layout-and-controller-flow.md)
- Kế hoạch chung: [Plan.md](../Plan.md)
- Danh sách: [README.md](README.md)

## Mục tiêu

Chuẩn bị form review dùng chung và kiểm tra request phía server.

## Điều kiện bắt đầu

Đọc [AGENT.md](../../AGENT.md), [coding_style.md](../../coding_style.md), [progress](../../docs/progress.md) và tài liệu liên quan. Hoàn thành các dependency trên trước khi thực hiện. Nếu thiếu đầu vào bắt buộc, ghi rõ ở phần kết quả thực tế.

## Phạm vi và file dự kiến

Template form, helper validation/CSRF trong includes/; chưa thêm/sửa DB.

Chỉ sửa phần cần cho mục tiêu task. Không thay cấu trúc lab hoặc thêm tính năng ngoài MVP.

## Checklist thực hiện

- [ ] Định nghĩa dữ liệu form theo schema: title, body, rating, review_date, author_id, category_id; ảnh bổ sung ở task 10.
- [ ] Dùng $review, $authors, $categories, $errors rõ nghĩa; mỗi input có label.
- [ ] Kiểm tra scalar trước trim; bắt buộc, độ dài, rating, ngày và khóa ngoại theo giá trị đã xác nhận task 01.
- [ ] Giữ dữ liệu nhập khi lỗi, escape khi render; validation HTML5 bổ trợ PHP.
- [ ] Khởi động session trước output; tạo token bằng random_bytes, kiểm tra token scalar bằng hash_equals; token sai/thiếu trả 403 trước thao tác ghi.
- [ ] Giới hạn method theo từng controller; request ngoài GET/POST được trả 405 với Allow phù hợp.

## Kiểm thử

- [ ] Thử trường rỗng, độ dài/rating sai, ngày không hợp lệ, array input và author/category không tồn tại.
- [ ] Kiểm tra token đúng/sai/thiếu và không có thao tác DB khi lỗi.
- [ ] Kiểm tra form bằng bàn phím và khi JavaScript tắt.
- [ ] Chạy lint cho PHP thay đổi theo coding_style.md; nếu không chạy được, ghi lý do và không ghi Pass.

## Tiêu chí hoàn thành

Form dùng được cho cả thêm/sửa; lỗi hiển thị theo trường và CSRF bảo vệ request POST.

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
