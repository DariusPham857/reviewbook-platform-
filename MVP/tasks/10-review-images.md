# Task 10 — Upload và hiển thị ảnh

- Trạng thái: Todo
- Phụ thuộc: [Task 07](07-add-review.md), [Task 08](08-edit-review.md), [Task 09](09-delete-review.md)
- Kế hoạch chung: [Plan.md](../Plan.md)
- Danh sách: [README.md](README.md)

## Mục tiêu

Hoàn thiện ảnh cho mỗi review và xử lý vòng đời file.

## Điều kiện bắt đầu

Đọc [AGENT.md](../../AGENT.md), [coding_style.md](../../coding_style.md), [progress](../../docs/progress.md) và tài liệu liên quan. Hoàn thành các dependency trên trước khi thực hiện. Nếu thiếu đầu vào bắt buộc, ghi rõ ở phần kết quả thực tế.

## Phạm vi và file dự kiến

Helper upload, form multipart, controller thêm/sửa/xóa, template danh sách/chi tiết và uploads/.

Chỉ sửa phần cần cho mục tiêu task. Không thay cấu trúc lab hoặc thêm tính năng ngoài MVP.

## Checklist thực hiện

- [ ] Áp dụng loại ảnh/kích thước được chốt ở task 01; kiểm tra upload error, MIME thật bằng fileinfo và extension do server chọn.
- [ ] Sinh filename ngẫu nhiên; chỉ lưu filename trong DB, không nhận đường dẫn từ request.
- [ ] Chặn thực thi PHP trong uploads/ theo cấu hình Apache/XAMPP và kiểm tra chặn truy cập thực tế.
- [ ] Thêm review yêu cầu ảnh hợp lệ; sửa không chọn ảnh giữ ảnh cũ.
- [ ] Khi thay ảnh, chỉ dọn ảnh cũ sau khi cập nhật DB thành công; DB lỗi phải dọn ảnh mới.
- [ ] Khi xóa review, dọn file do ứng dụng quản lý sau khi xóa DB; lỗi dọn file ghi log để xử lý.
- [ ] Hiển thị ảnh và alt mô tả; xử lý bản ghi thử nghiệm cũ chưa có ảnh trước nghiệm thu.

## Kiểm thử

- [ ] Thử ảnh hợp lệ, sai MIME, file PHP đổi đuôi, file quá lớn và upload error.
- [ ] Thử sửa không thay ảnh, thay ảnh thành công và lỗi DB sau upload.
- [ ] Thử xóa review và lỗi dọn file; xác nhận không xóa ngoài uploads/ và không thực thi script upload.
- [ ] Chạy lint cho PHP thay đổi theo coding_style.md; nếu không chạy được, ghi lý do và không ghi Pass.

## Tiêu chí hoàn thành

Mỗi review nghiệm thu có ảnh; các luồng thêm/sửa/xóa không làm mất ảnh cũ khi DB thất bại.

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
