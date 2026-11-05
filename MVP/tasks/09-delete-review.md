# Task 09 — Xóa review

- Trạng thái: Todo
- Phụ thuộc: [Task 05](05-review-detail.md), [Task 06](06-form-validation-and-csrf.md)
- Kế hoạch chung: [Plan.md](../Plan.md)
- Danh sách: [README.md](README.md)

## Mục tiêu

Xóa review qua bước xác nhận và POST có CSRF.

## Điều kiện bắt đầu

Đọc [AGENT.md](../../AGENT.md), [coding_style.md](../../coding_style.md), [progress](../../docs/progress.md) và tài liệu liên quan. Hoàn thành các dependency trên trước khi thực hiện. Nếu thiếu đầu vào bắt buộc, ghi rõ ở phần kết quả thực tế.

## Phạm vi và file dự kiến

deletereview.php, deleteReview() và template xác nhận; ảnh tích hợp ở task 10.

Chỉ sửa phần cần cho mục tiêu task. Không thay cấu trúc lab hoặc thêm tính năng ngoài MVP.

## Checklist thực hiện

- [ ] GET chỉ đọc review và hiển thị xác nhận tên review cùng nút hủy.
- [ ] POST kiểm tra ID ở URL, CSRF và review tồn tại trước khi xóa.
- [ ] Tạo deleteReview($pdo, $reviewId), trả số dòng bị xóa.
- [ ] Xử lý bản ghi đã bị xóa; thành công redirect index.php rồi exit.
- [ ] Bảo đảm template xác nhận escape title; không có thao tác xóa qua GET.

## Kiểm thử

- [ ] GET/xem trước/link crawler không xóa DB.
- [ ] POST hợp lệ xóa đúng review; token sai/thiếu không thay đổi dữ liệu.
- [ ] Thử ID không tồn tại và kiểm tra nút hủy.
- [ ] Chạy lint cho PHP thay đổi theo coding_style.md; nếu không chạy được, ghi lý do và không ghi Pass.

## Tiêu chí hoàn thành

Xóa đúng bản ghi chỉ qua POST hợp lệ và có xác nhận rõ.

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
