# Bookblog

Bookblog dùng PHP thuần + PDO + MySQL. 

```text
bookblog/
├── website/
│   ├── index.php
│   ├── include/              # init, config, PDO, function, auth/session, error handler
│   ├── model/                # home, review, add/edit/delete, contact, cover
│   ├── asset/
│   │   ├── templates/        # *.html.php và layout/header/sidebar/footer
│   │   ├── css/
│   │   ├── js/
│   │   ├── image/
│   │   └── uploads/covers/
│   └── PHPMailer/
├── database_bookblog.sql
├── .env                      # Riêng tư, không commit
├── var/                      # Session, config runtime, log, evidence
├── scripts/
├── docs/
└── MVP/
```

## Chạy local

1. Bật MySQL trong Laragon.
2. Từ thư mục bookblog chạy:

```powershell
python scripts/start_local.py
```

Website: http://localhost:8071/model/home.php. Trang gốc tự chuyển tới home. phpMyAdmin: http://localhost:8081/ (root, mật khẩu trống trong cấu hình local hiện tại).

Chạy riêng PHP server từ bookblog:

```powershell
& 'E:/laragon/bin/php/php-8.4.12-nts-Win32-vs17-x64/php.exe' -c var/local-php.ini -S 127.0.0.1:8071 -t website website/router.php
```

Apache/XAMPP đặt DocumentRoot tới đường dẫn tuyệt đối bookblog/website, bật AllowOverride để các file .htaccess chặn include/templates/uploads/PHPMailer. PHP development server phải dùng website/router.php. Apache thực tế chưa được kiểm tra.

## Luồng code

`index.php` → `model/home.php` → `include/init.php` → hàm PDO trong `include/function.php` → template `.html.php` → output buffering thành `$contentView` → layout/header/sidebar/footer.

`model/` là các trang điều phối request, đúng cách đặt tên trong Edusite. Trang form nạp `include/check_session.php`; logic session/CSRF và đăng nhập nằm trong `include/auth.php`, dữ liệu PHP session vẫn lưu tại var/sessions ngoài web root. Không thêm nghiệp vụ Q&A/voting.

## Database và cấu hình

Tài khoản đăng ký tại `/model/sign_up.php`, đăng nhập tại `/model/login.php`. Mật khẩu được lưu dạng hash trong bảng `account`; PHP session lưu trạng thái đăng nhập. Cần đăng nhập để thêm review; user chỉ có thể sửa/xóa review mình tạo, còn admin có thể quản lý tất cả review. Review cũ giữ chủ sở hữu rỗng để không làm sai lệch dữ liệu.

Với database đã có, chạy một lần `php scripts/migrate_user_management.php`. Script thêm role `admin`/`user`, profile/avatar, trạng thái khóa và ownership nullable; nó gán role admin cho `khanhninhkhoi@gmail.com` nếu tài khoản này đã tồn tại. Tài khoản mới luôn là `user`; không có xác thực email hoặc đổi/quên mật khẩu.

Database chính: MySQL Laragon 127.0.0.1:3306, tên bookblog_mvp. Dữ liệu nằm trong E:/laragon/data/mysql-8.4. Instance thử nghiệm 33071 đã được xóa.

Cấu hình DB và Gmail SMTP được đọc từ `.env` ở ngoài website. `.env.example` chỉ có placeholder. Không commit file chứa mật khẩu. Xem [hướng dẫn Laragon/Gmail](docs/laragon-gmail.md).

Cài mới: tạo database rỗng, điền env và chạy `php scripts/setup_db.php`; script dùng database_bookblog.sql và từ chối nếu bảng đã tồn tại. Không import đè dữ liệu hiện tại.

## Kiểm thử

- PHP lint: `bash scripts/lint.sh`, đặt PHP_BIN nếu PHP chưa có trên PATH.
- HTTP CRUD/validation/CSRF/ảnh: `python scripts/verify_mvp.py`; chỉ chạy trên môi trường local, tạo/xóa review riêng của suite. Mặc định không gửi contact hợp lệ tới Gmail.
- Mail loopback: `python scripts/verify_mail.py`; server thử riêng, không gửi ra ngoài.
- Browser: `python scripts/verify_browser.py`; Chrome/Edge desktop và mobile, cần Playwright.
- Export: `php scripts/export_db.php` hoặc `bash scripts/export_db.sh` với MYSQLDUMP_BIN và DB_PORT phù hợp.
- Gmail auth: `php -c var/local-php.ini scripts/check_smtp.php`; thêm `--send` để gửi thư thử tới MAIL_ADMIN.

46 kiểm tra HTTP và 4 kiểm tra mail local đã đạt sau chuyển cấu trúc. Gmail thật chưa xác nhận do network của agent bị chặn; Firefox và Apache thực tế chưa kiểm tra. Code lab/brief gốc vẫn cần đối chiếu trước nghiệm thu assignment. Source trước thay đổi được lưu riêng tại var/before-edusite-structure.zip, không gồm .env.
