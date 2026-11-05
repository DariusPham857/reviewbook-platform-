# Task 07 — Thêm review

- Trạng thái: Todo
- Phụ thuộc: [Task 04](04-review-list-and-join.md), [Task 06](06-form-validation-and-csrf.md)
- Kế hoạch chung: [Plan.md](../Plan.md)
- Danh sách: [README.md](README.md)

## Mục tiêu

Lưu một review mới qua form POST hợp lệ.

## Điều kiện bắt đầu

Đọc [AGENT.md](../../AGENT.md), [coding_style.md](../../coding_style.md), [progress](../../docs/progress.md) và tài liệu liên quan. Hoàn thành các dependency trên trước khi thực hiện. Nếu thiếu đầu vào bắt buộc, ghi rõ ở phần kết quả thực tế.

## Phạm vi và file dự kiến

addreview.php, insertReview() và form dùng chung; ảnh hoàn thiện ở task 10.

Chỉ sửa phần cần cho mục tiêu task. Không thay cấu trúc lab hoặc thêm tính năng ngoài MVP.

## Checklist thực hiện

- [ ] GET nạp danh sách author/category và giá trị form ban đầu.
- [ ] POST kiểm tra method, CSRF và toàn bộ dữ liệu trước khi insert.
- [ ] Tạo insertReview($pdo, $review), dùng tham số và trả ID mới.
- [ ] Sau khi lưu thành công redirect về index.php rồi exit; không xuất HTML trước redirect.
- [ ] Khi lỗi DB, log nội bộ và hiển thị thông báo chung; giữ dữ liệu form.
- [ ] Cho phép bước tích hợp CRUD chưa có ảnh theo nullability schema đã xác nhận; chưa nghiệm thu đầy đủ tính năng review trước task 10.

## Kiểm thử

- [ ] Thêm review hợp lệ rồi kiểm tra DB và danh sách JOIN.
- [ ] Dữ liệu sai/CSRF sai không thêm bản ghi; refresh sau redirect không lặp insert.
- [ ] Thử lỗi DB và kiểm tra không lộ thông tin nội bộ.
- [ ] Chạy lint cho PHP thay đổi theo coding_style.md; nếu không chạy được, ghi lý do và không ghi Pass.

## Tiêu chí hoàn thành

Thêm review và redirect hoạt động; validation chặn dữ liệu lỗi; ảnh còn chờ task 10.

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
