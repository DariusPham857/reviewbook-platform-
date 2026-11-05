# Danh sách task — Bookblog MVP

Đọc [Plan](../Plan.md), [AGENT.md](../../AGENT.md) và [coding style](../../coding_style.md) trước khi làm.

Thứ tự mặc định: 01 → 12. Tất cả task đang Todo; chưa triển khai tính năng PHP.

| ID | Task | Trạng thái | Phụ thuộc |
|---|---|---|---|
| 01 | [Kiểm tra code lab và yêu cầu](01-review-lab-and-requirements.md) | Todo | — |
| 02 | [Database và PDO](02-database-and-pdo.md) | Todo | 01 |
| 03 | [Layout và luồng Controller/View](03-layout-and-controller-flow.md) | Todo | 01 |
| 04 | [Danh sách review và JOIN](04-review-list-and-join.md) | Todo | 02, 03 |
| 05 | [Chi tiết review](05-review-detail.md) | Todo | 04 |
| 06 | [Form dùng chung, validation và CSRF](06-form-validation-and-csrf.md) | Todo | 02, 03 |
| 07 | [Thêm review](07-add-review.md) | Todo | 04, 06 |
| 08 | [Sửa review](08-edit-review.md) | Todo | 05, 07 |
| 09 | [Xóa review](09-delete-review.md) | Todo | 05, 06 |
| 10 | [Upload và hiển thị ảnh](10-review-images.md) | Todo | 07, 08, 09 |
| 11 | [Contact form](11-contact-form.md) | Todo | 03, 06 |
| 12 | [Kiểm thử toàn bộ MVP](12-final-verification.md) | Todo | 01, 02, 03, 04, 05, 06, 07, 08, 09, 10, 11 |

## Cách sử dụng

- Todo: chưa bắt đầu; In progress: đang thực hiện; Blocked: thiếu đầu vào bắt buộc; Done: đạt tiêu chí và có bằng chứng kiểm thử.
- Đồng bộ trạng thái tại đây và trong file task sau mỗi lần thực hiện.
- Chỉ bắt đầu khi dependency đã hoàn thành; mặc định làm tuần tự.
- Khi thiếu đầu vào, ghi rõ điều còn thiếu trong kết quả thực tế; không tự đánh dấu Done.
- Các task 07–09 chưa nghiệm thu đầy đủ ảnh; task 10 hoàn thiện chức năng review.
- Các checkbox trong file task là việc phải làm, không phải việc đã hoàn thành.
