# Task 05 — Chi tiết review

- Trạng thái: Todo
- Phụ thuộc: [Task 04](04-review-list-and-join.md)
- Kế hoạch chung: [Plan.md](../Plan.md)
- Danh sách: [README.md](README.md)

## Mục tiêu

Đọc và hiển thị một review bằng ID.

## Điều kiện bắt đầu

Đọc [AGENT.md](../../AGENT.md), [coding_style.md](../../coding_style.md), [progress](../../docs/progress.md) và tài liệu liên quan. Hoàn thành các dependency trên trước khi thực hiện. Nếu thiếu đầu vào bắt buộc, ghi rõ ở phần kết quả thực tế.

## Phạm vi và file dự kiến

review.php, findReviewById() và template chi tiết; chưa sửa/xóa dữ liệu.

Chỉ sửa phần cần cho mục tiêu task. Không thay cấu trúc lab hoặc thêm tính năng ngoài MVP.

## Checklist thực hiện

- [ ] Tạo findReviewById($pdo, $reviewId), trả associative row hoặc false; JOIN lấy tên author/category.
- [ ] Kiểm tra ID là scalar và số nguyên dương trước khi gọi Model.
- [ ] Trả 400 khi ID sai/thiếu và 404 khi không tìm thấy; chọn template lỗi phù hợp.
- [ ] Hiển thị nội dung review đã escape, giữ xuống dòng bằng CSS hoặc escape trước nl2br.
- [ ] Liên kết về danh sách; chuẩn bị liên kết sửa/xóa khi các trang đó được triển khai.

## Kiểm thử

- [ ] Thử ID hợp lệ, thiếu ID, ID dạng mảng, số âm, chữ và ID chưa tồn tại.
- [ ] Kiểm tra HTTP status và nội dung chứa script được hiển thị an toàn.
- [ ] Chạy lint cho PHP thay đổi theo coding_style.md; nếu không chạy được, ghi lý do và không ghi Pass.

## Tiêu chí hoàn thành

Chi tiết hiển thị đúng; ID sai và bản ghi không tồn tại được xử lý riêng.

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
