# Quy ước coding — Bookblog

Áp dụng cho mọi code mới và code sửa trong `bookblog/`, kể cả code do AI tạo.
Theo yêu cầu mới nhất, cấu trúc tham chiếu là `../edusiteWebsite/website`: code web nằm trong `website/`, trang xử lý nằm trong `model/`, hàm/config/session trong `include/`, giao diện trong `asset/templates/`; giữ PHP thuần và PDO.
Mục tiêu: code đơn giản, đọc được từ trên xuống, chạy được trên XAMPP và người học giải thích được trong buổi viva.
Đọc cùng [AGENT.md](AGENT.md). Các hard rules trong AGENT.md được ưu tiên khi có xung đột.

## 1. Cách học từ monastore

Nguồn cấu trúc hiện tại đã chuyển sang Edusite: đọc index.php, include/init.php, include/function.php, include/check_session.php, model/home.php, model/questions.php và asset/templates/layout.html.php. Lấy cách chia thư mục và luồng xử lý, không sao chép credential, dữ liệu hay nghiệp vụ Q&A/login/voting. Ghi chú monastore bên dưới là nguồn tham khảo ban đầu.

Đã tham khảo các file trong `../monastore/`: `app/Controllers/StoreController.php`, `app/Controllers/AuthController.php`, `app/Models/Product.php`, `app/Models/Customer.php`, `app/Core/Database.php`, `app/Core/View.php`, `app/Views/store/index.php` và `css/auth.css`.

Giữ những điểm dễ hiểu:

- Tên biến và hàm thể hiện việc đang làm; mỗi phần xử lý một trách nhiệm.
- Luồng xử lý rõ: nhận dữ liệu → kiểm tra → truy vấn → hiển thị hoặc chuyển trang.
- Giao diện dùng HTML thông thường, CSS riêng và ít JavaScript.
- Thông báo lỗi cụ thể; giữ lại dữ liệu hợp lệ khi form bị lỗi.

Điều chỉnh cho Bookblog:

- Giữ trách nhiệm controller/model/view, gom code hiện có vào các thư mục MVC theo yêu cầu người dùng.
- Dùng PDO thay cho MySQLi; không sao chép `Database` hay model của monastore.
- Ưu tiên hàm có tên rõ nghĩa; không đưa class MVC, router, autoloader hoặc framework vào MVP.
- Truyền biến cho template trực tiếp; tránh `extract()`, `compact()` và chuỗi fallback khó đọc khi có thể dùng biến rõ ràng.
- Dùng tên cột thống nhất theo schema đã xác nhận; không thử nhiều tên cột hoặc chỉ số mảng để đoán cấu trúc dữ liệu.

## 2. Cấu trúc và trách nhiệm

| Vị trí | Trách nhiệm |
|---|---|
| `website/index.php` | Chuyển tới model/home.php |
| `website/model/` | Trang PHP xử lý request, validation và chọn template |
| `website/include/init.php` | Nạp config, PDO, hàm dùng chung, xử lý lỗi và session |
| `website/include/config.php` | Đọc root .env, định nghĩa PROJECT_ROOT, WEBSITE_ROOT, BASE_URL |
| `website/include/database_connection.php` | Tạo kết nối PDO, utf8mb4 và exception |
| `website/include/function.php` | Hàm truy vấn, upload, validation, mail và render dùng chung |
| `website/include/auth.php`, `check_session.php` | Khởi tạo session và kiểm tra CSRF; chưa có login |
| `website/asset/templates/*.html.php` | HTML: foreach/if, escape, header/sidebar/footer và layout |
| `website/asset/css/`, `js/`, `image/` | Tài nguyên giao diện |
| `website/asset/uploads/covers/` | File ảnh, chặn truy cập trực tiếp |
| `website/PHPMailer/` | Thư viện SMTP giữ nguyên source/license |

Website là document root. Trang model nạp init.php/check_session.php trước output; renderPage dùng ob_start → template.html.php → ob_get_clean thành $contentView → layout.html.php. Tên model ở đây theo Edusite, là trang điều phối request chứ không phải class ORM. Không thêm framework.
Không đặt SQL trong template. Không đọc `$_POST` trong hàm DB; controller truyền tham số vào hàm.
Chỉ tách hàm dùng chung khi có nhu cầu thực tế hoặc khi việc tách giúp giải thích code dễ hơn.

## 3. Cách viết PHP

- Thụt lề 4 dấu cách, không dùng tab; mỗi câu lệnh một dòng.
- Dùng UTF-8; file chỉ chứa PHP không có thẻ đóng `?>`.
- Biến và hàm dùng `camelCase`: `$reviewId`, `$errors`, `findReviewById()`.
- Bảng và cột DB dùng `snake_case`: `review`, `author_id`, `review_date`.
- Giữ tên file theo lab; file mới dùng tên dễ đoán như `addreview.php`, tránh trộn nhiều kiểu đặt tên.
- Dùng `if`, `else`, `foreach` rõ ràng. Không lồng ternary, không nhồi nhiều thao tác vào một dòng.
- Kiểm tra trường hợp dữ liệu không hợp lệ sớm; tránh lồng nhiều tầng điều kiện.
- Khởi tạo biến trước khi dùng. Không dùng `@` để che warning hoặc exception.
- Comment bằng tiếng Anh đơn giản khi cần giải thích lý do hoặc bước xử lý; không comment lại điều hiển nhiên.
- Không thêm type, pattern hoặc thư viện chỉ để code trông chuyên nghiệp; dùng những gì phù hợp với bài lab và giải thích được.

Ví dụ **hàm truy vấn**, đặt trong `website/include/function.php` sau khi xác nhận schema thực tế:

```php
function findReviewById(PDO $pdo, int $reviewId): array|false
{
    $sql = 'SELECT id, title, body, rating FROM review WHERE id = :id';
    $statement = $pdo->prepare($sql);
    $statement->execute(['id' => $reviewId]);

    return $statement->fetch(PDO::FETCH_ASSOC);
}
```

Ví dụ trên cần PHP 8 trở lên do kiểu trả về `array|false`. Kiểm tra phiên bản PHP của XAMPP trước khi dùng; nếu lab dùng PHP cũ hơn, bỏ union return type này. Controller phải kiểm tra kết quả `false` trước khi hiển thị review.

## 4. Dữ liệu, form và bảo mật

- Tất cả truy vấn dùng PDO prepared statements và tham số; không nối dữ liệu người dùng vào SQL.
- Dùng tên cột cụ thể, alias rõ ràng khi JOIN, ví dụ `author.name AS author_name`.
- Kiểm tra kiểu dữ liệu trước khi `trim()`; request có thể chứa mảng thay vì chuỗi.
- Kiểm tra ID là số nguyên dương, trường bắt buộc, giới hạn độ dài và rating theo yêu cầu đã xác nhận. Không coi ép kiểu `(int)` là validation.
- Validation ở cả HTML5 và PHP. Khi lỗi, hiển thị thông báo gần trường nhập và giữ nội dung người dùng đã nhập.
- Dùng GET để đọc; dùng POST cho thêm, sửa, xóa và gửi contact. Các form POST cần CSRF token được kiểm tra ở server.
- Sau khi ghi thành công: `header('Location: index.php');` rồi `exit;`, trước mọi HTML output.
- Escape dữ liệu động trong HTML bằng `htmlspecialchars($value, ENT_QUOTES, 'UTF-8')`. Chuẩn hóa dữ liệu nullable trước khi truyền vào hàm.
- JavaScript dùng `textContent` khi chèn văn bản của người dùng; không ghép dữ liệu vào `innerHTML`.
- Upload phải kiểm tra mã lỗi, kích thước và MIME thật ở server; sinh tên mới, chỉ lưu filename vào DB và không cho thư mục upload thực thi PHP.
- Lỗi DB được ghi log phía server; giao diện chỉ hiển thị thông báo dễ hiểu, không lộ SQL hoặc mật khẩu.
- Contact form kiểm tra email, nội dung và ký tự xuống dòng trong giá trị dùng cho mail header. Chỉ báo thành công dựa trên kết quả gửi thực tế; kiểm tra nhận mail riêng.
- Không commit thông tin đăng nhập thật. Nếu sau này cần tài khoản, dùng `password_hash()` và `password_verify()`; không lưu hoặc chấp nhận mật khẩu plaintext.

## 5. HTML, CSS và JavaScript

- Dùng `header`, `nav`, `main`, `footer`, heading đúng thứ bậc và `lang` phù hợp nội dung.
- Mỗi input có label liên kết bằng `for`/`id`; button ghi rõ hành động và có `type` phù hợp.
- Ảnh bìa có alt mô tả; thao tác được bằng bàn phím, focus nhìn thấy rõ, màu đủ tương phản.
- CSS dùng class mô tả như `.review-card`, `.form-error`; thụt lề 4 dấu cách, mỗi thuộc tính một dòng.
- Layout đơn giản bằng Flexbox hoặc Grid; kiểm tra màn hình nhỏ và tránh kích thước cố định gây tràn ngang.
- JavaScript chỉ hỗ trợ trải nghiệm. CRUD và validation PHP vẫn hoạt động khi tắt JavaScript.

## 6. Triển khai MVP theo từng bước chạy được

MVP vẫn phải đáp ứng các tính năng bắt buộc trong AGENT.md. Làm theo thứ tự:

1. Xác nhận code lab, phiên bản PHP, schema và kết nối PDO.
2. Hiển thị danh sách review với JOIN author/category và trạng thái chưa có dữ liệu.
3. Thêm review, kiểm tra form và lưu DB.
4. Sửa review có sẵn; xử lý ID sai hoặc review không tồn tại.
5. Xóa bằng form POST có xác nhận rõ ràng và kiểm tra CSRF.
6. Upload và hiển thị ảnh cho mỗi review; xử lý file sai định dạng hoặc quá lớn.
7. Contact form gửi email admin, có validation và thông báo kết quả.
8. Hoàn thiện accessibility, responsive và kiểm thử các luồng chính.

Mỗi bước hoàn thành gồm controller, hàm DB, template và kiểm tra cần thiết để dùng được chức năng đó.
Chưa thêm đăng nhập, giỏ hàng, API, SPA hoặc hệ thống phân quyền nếu yêu cầu dự án chưa cần.
Không đánh dấu chức năng hoàn thành bằng dữ liệu giả hoặc chỉ vì đã tạo file.

## 7. Quy trình khi sửa code

1. Đọc AGENT.md, file này, `docs/progress.md` và tài liệu liên quan trong `references/`.
2. Nêu ngắn gọn việc sẽ làm và file sẽ sửa. Chỉ thực hiện phạm vi task đã được yêu cầu.
3. Sửa phần nhỏ nhất đủ để chức năng chạy; giữ phong cách code lab xung quanh.
4. Chạy `scripts/lint.sh` khi script đã có. Nếu chưa có, chạy `php -l` cho từng file PHP thay đổi khi PHP CLI sẵn sàng; ghi rõ kiểm tra nào chưa chạy được.
5. Kiểm tra luồng thành công, dữ liệu sai/rỗng, ID không tồn tại và lỗi liên quan đến chức năng. Kiểm tra trình duyệt khi thay đổi giao diện.
6. Ghi kết quả thực tế vào `docs/test-log.md`, cập nhật `docs/progress.md` và `docs/ai-usage-log.md`. Không ghi pass cho kiểm tra chưa thực hiện.
7. Giải thích ngắn: thay đổi gì, vì sao và kiểm tra thế nào. Người học cần theo được luồng request → validation → DB → template.

Với thay đổi chỉ có tài liệu, kiểm tra nội dung và đường dẫn liên kết; không cần chạy PHP hoặc đánh dấu chức năng MVP là hoàn thành.
