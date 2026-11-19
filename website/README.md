# Bookblog website

Cấu trúc xử lý theo mẫu edusiteWebsite: index.php → model/home.php → include/init.php → hàm PDO trong include/function.php → asset/templates/*.html.php → layout.html.php.

Từ thư mục bookblog chạy `python scripts/start_local.py`. Hoặc:

```powershell
& 'E:/laragon/bin/php/php-8.4.12-nts-Win32-vs17-x64/php.exe' -c var/local-php.ini -S 127.0.0.1:8071 -t website website/router.php
```

Website: http://localhost:8071/model/home.php. Cấu hình thật ở file .env bên ngoài website; không chép credential từ Edusite. MySQL dùng database_bookblog.sql ở thư mục cha cho cài mới; database Laragon hiện tại đã có dữ liệu nên không import lại.

Model ở đây mang nghĩa trang xử lý request giống tên thư mục của Edusite. Đăng ký/đăng nhập nằm trong model/sign_up.php và model/login.php; nghiệp vụ vẫn là review và contact của Bookblog.
