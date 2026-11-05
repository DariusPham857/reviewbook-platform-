# Plan MVC — Bookblog MVP

## Mục tiêu và hiện trạng

Tạo MVP PHP thuần + PDO + MySQL chạy trên XAMPP, đọc được từ trên xuống và giải thích được trong viva. Mở rộng code lab Jokes, không thay bằng bộ khung mới.

Đọc [AGENT.md](../AGENT.md) và [coding_style.md](../coding_style.md) trước khi thực hiện. Đây là kế hoạch triển khai, không phải bằng chứng tính năng đã chạy.

Tại thời điểm lập plan (2026-11-05), bookblog mới có tài liệu, chưa có PHP hoặc script lint. Code lab, brief và lab notes được nhắc trong tài liệu nhưng chưa có trong bookblog; schema hiện tại là bản nháp. Task 01 xác nhận đầu vào trước khi triển khai.

## Phân chia MVC

Sơ đồ chức năng: [Use case diagram](diagrams/README.md) (file draw.io chỉnh sửa được và PNG xem trước).

| Thành phần | Vị trí | Trách nhiệm |
|---|---|---|
| Model | includes/DatabaseConnection.php và includes/DatabaseFunctions.php | Kết nối PDO, hàm truy vấn có tham số, trả dữ liệu |
| View | templates/ | Layout, danh sách, chi tiết, form dùng chung, xác nhận xóa, contact và lỗi |
| Controller | Các trang PHP ở gốc | Nhận request, validation, gọi Model, chọn template hoặc redirect |
| Tài nguyên | css/, images/, uploads/ | CSS và ảnh theo cấu trúc lab |

Không dùng framework, router, class MVC hoặc autoloader. Không sao chép MySQLi từ monastore. Giữ cách ghép layout của lab khi đã có code nguồn.

Model không đọc request, không in HTML. View không truy vấn DB hoặc xử lý POST. Controller phải hoàn tất xử lý header trước khi render HTML.

Luồng: request → controller kiểm tra dữ liệu → Model dùng PDO với MySQL → controller truyền biến → template hiển thị. Ghi thành công → redirect → GET.

## Model và dữ liệu

Dùng schema nháp trong [schema.md](../references/schema.md) để đối chiếu ở task 01: author (reviewer), category, review; review liên kết author/category qua khóa ngoại.

Các hàm dự kiến trong DatabaseFunctions.php:
- findAllReviews($pdo): mảng associative; không có dữ liệu trả [].
- findReviewById($pdo, $reviewId): một associative row hoặc false.
- insertReview($pdo, $review): ID bản ghi mới.
- updateReview($pdo, $reviewId, $review): số dòng bị tác động; 0 có thể là dữ liệu không đổi.
- deleteReview($pdo, $reviewId): số dòng đã xóa.
- findAllAuthors($pdo), findAllCategories($pdo): mảng dữ liệu cho form.

Truy vấn dùng cột cụ thể, prepared statements và tham số. JOIN trả tên qua alias author_name, category_name. Không coi ép kiểu số là validation. Kiểu khai báo PHP phải tương thích phiên bản XAMPP đã xác nhận.

MVP chọn author/category từ dữ liệu khởi tạo, chưa thêm trang quản lý riêng. Giới hạn độ dài, rating, ngày, MIME/kích thước ảnh phải được chốt theo brief/schema ở task 01, không coi giá trị chưa xác nhận là yêu cầu.

## Các trang và giao diện giữa các phần

| Controller | GET | POST |
|---|---|---|
| index.php | Danh sách review và JOIN | Không hỗ trợ |
| review.php?id=… | Chi tiết | Không hỗ trợ |
| addreview.php | Form mới | Kiểm tra và thêm |
| editreview.php?id=… | Form điền dữ liệu | Kiểm tra và sửa |
| deletereview.php?id=… | Xác nhận | Kiểm tra và xóa |
| contact.php | Form liên hệ | Kiểm tra và gửi email |

Controller truyền biến có tên rõ: $reviews, $review, $authors, $categories, $errors. Không dùng extract()/compact(). Form thêm/sửa dùng chung template.

ID sai/thiếu trả 400; review không tồn tại trả 404; phương thức không hỗ trợ trả 405; CSRF sai trả 403. ID ở URL là mục tiêu duy nhất cho sửa/xóa, kiểm tra lại trên POST.

Validation ở HTML5 và PHP, kiểm tra scalar trước trim và kiểm tra khóa ngoại tồn tại. Giữ dữ liệu khi lỗi, escape khi hiển thị bằng htmlspecialchars với ENT_QUOTES và UTF-8. Các form POST được kiểm tra CSRF trước thao tác ghi/gửi.

Thêm/sửa/xóa thành công redirect về index.php rồi exit. Lỗi DB ghi log phía server; giao diện không lộ SQL/mật khẩu.

## Ảnh và contact

Upload kiểm tra mã lỗi, kích thước, MIME thật; server sinh filename và chỉ lưu filename vào DB. Thư mục uploads không được thực thi PHP.

Thêm review cần ảnh ở MVP hoàn chỉnh. Sửa không chọn ảnh mới giữ ảnh cũ; chỉ dọn ảnh cũ sau khi DB cập nhật thành công, DB lỗi dọn ảnh mới. Xóa DB thành công mới dọn ảnh; lỗi dọn file phải ghi log.

Contact dùng cơ chế mail đã học và cấu hình xác nhận ở task 01. Địa chỉ admin/From lấy từ cấu hình cố định; Reply-To được validation và chặn CR/LF. Báo đúng kết quả gửi; kiểm tra nhận thư riêng, không suy ra đã nhận chỉ từ mail() trả true.

## Thứ tự triển khai

Thực hiện mặc định task 01 → 12 trong [danh sách task](tasks/README.md). Dependency được ghi riêng ở mỗi task.

Các bước 07–09 là tích hợp CRUD trung gian; tính năng review chỉ nghiệm thu đầy đủ sau task 10 có ảnh. Không đánh dấu task Done chỉ vì đã tạo file tài liệu.

Không thêm đăng nhập, phân quyền, API, SPA, giỏ hàng hoặc viết report cho sinh viên.

## Kiểm thử và nghiệm thu

- PHP lint cho code thay đổi; kiểm thử qua XAMPP/MySQL thật, không chỉ dữ liệu giả.
- CRUD đúng bản ghi, refresh sau redirect không lặp thao tác; danh sách và chi tiết hiển thị JOIN.
- Kiểm tra dữ liệu rỗng/sai, array input, ID không tồn tại, HTTP status và CSRF.
- Nội dung HTML được escape; không ghép request vào SQL; upload độc hại bị từ chối.
- Mỗi review nghiệm thu có ảnh; thay ảnh và lỗi DB không làm mất ảnh cũ.
- Contact có kết quả gửi đúng; bằng chứng nhận thư ghi riêng.
- Kiểm tra keyboard, label, alt, focus, contrast, responsive, Chrome/Firefox và tắt JavaScript.
- SQL export khớp schema/ERD; không có warning PHP trong luồng chính.

Mỗi task cập nhật [progress](../docs/progress.md), [test log](../docs/test-log.md), [AI usage log](../docs/ai-usage-log.md) và trạng thái task. Không ghi Pass cho kiểm tra chưa chạy.

## Đầu vào và giả định

Code lab là đầu vào bắt buộc để mở rộng đúng yêu cầu. Nếu còn thiếu nguồn hoặc cấu hình cần thiết, ghi rõ task bị chặn và thông tin cần bổ sung; không dựng framework thay thế.

Các quyết định MVC ở đây đã chốt; thông số tính năng phụ thuộc brief/schema được xác nhận ở task 01. Việc tạo bộ tài liệu này không hoàn thành bất kỳ task triển khai nào.
