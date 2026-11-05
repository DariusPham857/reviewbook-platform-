# Task 12 — Kiểm thử toàn bộ MVP

- Trạng thái: Todo
- Phụ thuộc: [Task 01](01-review-lab-and-requirements.md), [Task 02](02-database-and-pdo.md), [Task 03](03-layout-and-controller-flow.md), [Task 04](04-review-list-and-join.md), [Task 05](05-review-detail.md), [Task 06](06-form-validation-and-csrf.md), [Task 07](07-add-review.md), [Task 08](08-edit-review.md), [Task 09](09-delete-review.md), [Task 10](10-review-images.md), [Task 11](11-contact-form.md)
- Kế hoạch chung: [Plan.md](../Plan.md)
- Danh sách: [README.md](README.md)

## Mục tiêu

Xác nhận toàn bộ MVP hoạt động và ghi bằng chứng kiểm thử.

## Điều kiện bắt đầu

Đọc [AGENT.md](../../AGENT.md), [coding_style.md](../../coding_style.md), [progress](../../docs/progress.md) và tài liệu liên quan. Hoàn thành các dependency trên trước khi thực hiện. Nếu thiếu đầu vào bắt buộc, ghi rõ ở phần kết quả thực tế.

## Phạm vi và file dự kiến

Kiểm thử, sửa lỗi trong phạm vi MVP và docs/; không viết report cho sinh viên hoặc thêm tính năng mới.

Chỉ sửa phần cần cho mục tiêu task. Không thay cấu trúc lab hoặc thêm tính năng ngoài MVP.

## Checklist thực hiện

- [ ] Chạy scripts/lint.sh nếu có; nếu chưa có, chạy php -l cho mọi file PHP của MVP.
- [ ] Chạy CRUD/JOIN/ảnh/contact trên DB thử nghiệm thật với dữ liệu hợp lệ và dữ liệu lỗi.
- [ ] Kiểm tra 400/403/404/405, escape HTML, CSRF, SQL có tham số và upload không thực thi PHP.
- [ ] Kiểm tra không warning, navigation/label/alt/focus/contrast và không phụ thuộc JavaScript.
- [ ] Kiểm tra Chrome, Firefox và viewport nhỏ; đối chiếu ERD với SQL export.
- [ ] Cập nhật task index, progress, test log, AI usage log; viva notes chỉ ghi nội dung kỹ thuật người học cần hiểu.

## Kiểm thử

- [ ] Chạy lại chuỗi thêm → xem danh sách/chi tiết → sửa → thay ảnh → xóa.
- [ ] Kiểm tra dữ liệu rỗng, DB lỗi và mail thất bại; ghi kết quả thực tế, không tự điền Pass.
- [ ] Đối chiếu mọi yêu cầu bắt buộc với bằng chứng; ghi phần chưa kiểm tra hoặc lỗi còn tồn tại.
- [ ] Chạy lint cho PHP thay đổi theo coding_style.md; nếu không chạy được, ghi lý do và không ghi Pass.

## Tiêu chí hoàn thành

Các tính năng bắt buộc có bằng chứng kiểm tra đạt; mọi thiếu hụt được báo rõ, không đánh dấu Done khi còn yêu cầu bắt buộc chưa đạt.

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
