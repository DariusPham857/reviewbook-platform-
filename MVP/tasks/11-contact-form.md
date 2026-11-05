# Task 11 — Contact form

- Trạng thái: Todo
- Phụ thuộc: [Task 03](03-layout-and-controller-flow.md), [Task 06](06-form-validation-and-csrf.md)
- Kế hoạch chung: [Plan.md](../Plan.md)
- Danh sách: [README.md](README.md)

## Mục tiêu

Gửi email admin với validation và thông báo đúng kết quả.

## Điều kiện bắt đầu

Đọc [AGENT.md](../../AGENT.md), [coding_style.md](../../coding_style.md), [progress](../../docs/progress.md) và tài liệu liên quan. Hoàn thành các dependency trên trước khi thực hiện. Nếu thiếu đầu vào bắt buộc, ghi rõ ở phần kết quả thực tế.

## Phạm vi và file dự kiến

contact.php, template contact và helper gửi mail đơn giản; không lưu thư vào DB hoặc thêm hệ thống tài khoản.

Chỉ sửa phần cần cho mục tiêu task. Không thay cấu trúc lab hoặc thêm tính năng ngoài MVP.

## Checklist thực hiện

- [ ] Tạo form tên, email, nội dung với label, dữ liệu giữ lại và thông báo lỗi.
- [ ] Kiểm tra scalar, trường bắt buộc, email hợp lệ, giới hạn đã chốt và CSRF.
- [ ] Dùng địa chỉ admin/From cố định từ cấu hình; email người gửi chỉ dùng Reply-To sau validation và chặn CR/LF.
- [ ] Dùng cơ chế mail của lab và cấu hình đã xác nhận task 01; không tự thêm thư viện/framework.
- [ ] Kết quả gửi thành công dùng redirect + flash message; thất bại giữ form và báo lỗi.
- [ ] Ghi rõ mail() trả true là chấp nhận gửi, không chứng minh admin đã nhận; kiểm tra hộp thư riêng.

## Kiểm thử

- [ ] Thử email sai, mảng, CR/LF, trường trống, CSRF sai và nội dung HTML.
- [ ] Thử cơ chế mail thành công/thất bại; không báo thành công khi gửi thất bại.
- [ ] Thử nhận thư tại hộp thư admin; nếu thiếu cấu hình, ghi chưa kiểm tra thay vì Pass.
- [ ] Chạy lint cho PHP thay đổi theo coding_style.md; nếu không chạy được, ghi lý do và không ghi Pass.

## Tiêu chí hoàn thành

Form và kết quả gửi đúng; nhận mail được kiểm tra hoặc ghi rõ phần còn bị chặn.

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
