# Task 08 — Sửa review

- Trạng thái: Todo
- Phụ thuộc: [Task 05](05-review-detail.md), [Task 07](07-add-review.md)
- Kế hoạch chung: [Plan.md](../Plan.md)
- Danh sách: [README.md](README.md)

## Mục tiêu

Sửa đúng review và tái sử dụng form/validation.

## Điều kiện bắt đầu

Đọc [AGENT.md](../../AGENT.md), [coding_style.md](../../coding_style.md), [progress](../../docs/progress.md) và tài liệu liên quan. Hoàn thành các dependency trên trước khi thực hiện. Nếu thiếu đầu vào bắt buộc, ghi rõ ở phần kết quả thực tế.

## Phạm vi và file dự kiến

editreview.php, updateReview() và form review; xử lý file ảnh ở task 10.

Chỉ sửa phần cần cho mục tiêu task. Không thay cấu trúc lab hoặc thêm tính năng ngoài MVP.

## Checklist thực hiện

- [ ] GET xác thực ID, tìm review, nạp dữ liệu tham chiếu và điền form.
- [ ] POST xác thực lại ID, CSRF và sự tồn tại của review; dùng ID ở URL làm mục tiêu duy nhất.
- [ ] Tạo updateReview($pdo, $reviewId, $review), dùng tham số, trả số dòng bị tác động.
- [ ] Xử lý trường hợp dữ liệu không đổi: row count bằng 0 không tự động coi là review không tồn tại.
- [ ] Giữ form khi validation/lưu thất bại; thành công redirect index.php rồi exit.

## Kiểm thử

- [ ] Sửa một review và xác nhận các review khác không đổi.
- [ ] Thử dữ liệu không đổi, ID sai/không tồn tại, array input và CSRF sai.
- [ ] Kiểm tra dữ liệu nhập còn nguyên khi lỗi; refresh không lặp POST.
- [ ] Chạy lint cho PHP thay đổi theo coding_style.md; nếu không chạy được, ghi lý do và không ghi Pass.

## Tiêu chí hoàn thành

Sửa đúng bản ghi, không nhầm trường hợp không đổi dữ liệu với 404.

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
