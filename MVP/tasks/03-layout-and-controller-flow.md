# Task 03 — Layout và luồng Controller/View

- Trạng thái: Todo
- Phụ thuộc: [Task 01](01-review-lab-and-requirements.md)
- Kế hoạch chung: [Plan.md](../Plan.md)
- Danh sách: [README.md](README.md)

## Mục tiêu

Thiết lập luồng request và layout theo bài lab.

## Điều kiện bắt đầu

Đọc [AGENT.md](../../AGENT.md), [coding_style.md](../../coding_style.md), [progress](../../docs/progress.md) và tài liệu liên quan. Hoàn thành các dependency trên trước khi thực hiện. Nếu thiếu đầu vào bắt buộc, ghi rõ ở phần kết quả thực tế.

## Phạm vi và file dự kiến

Controller ở gốc, templates/ và css/; không router, class render hoặc autoloader.

Chỉ sửa phần cần cho mục tiêu task. Không thay cấu trúc lab hoặc thêm tính năng ngoài MVP.

## Checklist thực hiện

- [ ] Giữ cách ghép layout sẵn có của lab; tách navigation và nội dung trang theo cấu trúc đó.
- [ ] Controller chuẩn bị biến rồi include template trực tiếp; không dùng extract/compact.
- [ ] Đặt xử lý request, HTTP status và redirect trước mọi HTML output.
- [ ] Tạo vùng hiển thị lỗi và layout semantic với heading, main, navigation, footer.
- [ ] Tạo CSS cơ bản, focus rõ và bố cục không tràn trên màn hình nhỏ.

## Kiểm thử

- [ ] Mở trang qua XAMPP: layout và navigation hiển thị, không warning.
- [ ] Kiểm tra template không chứa SQL và controller không xuất HTML trước header.
- [ ] Thử bàn phím và viewport 375px.
- [ ] Chạy lint cho PHP thay đổi theo coding_style.md; nếu không chạy được, ghi lý do và không ghi Pass.

## Tiêu chí hoàn thành

Layout dùng chung chạy theo lab và luồng controller → template rõ ràng.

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
