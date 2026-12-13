# UniShare

UniShare là chợ đồ dùng sinh viên được xây dựng với Laravel 12, Blade, Bootstrap 5, JavaScript và MariaDB. Giao diện lấy logo, minh họa và bố cục từ thiết kế UniShare đã cung cấp.

## Chạy ở máy phát triển

1. Cài PHP 8.2 hoặc mới hơn, Composer và MariaDB. Bật các phần mở rộng PHP của Laravel, gồm `pdo_mysql`, `fileinfo`, `mbstring` và `openssl`.
2. Tạo cơ sở dữ liệu MariaDB trống với mã hóa `utf8mb4`. Sao chép `.env.example` thành `.env`, rồi nhập thông tin kết nối.
3. Từ thư mục ứng dụng, chạy các lệnh sau.

```sh
composer install
php artisan key:generate
php artisan migrate
php -d upload_max_filesize=4M -d post_max_size=24M artisan serve
```

Mở [http://127.0.0.1:8000](http://127.0.0.1:8000).

`php artisan test` chạy các bài kiểm thử bằng SQLite trong bộ nhớ. Cần bật `pdo_sqlite` và `gd` cho phần kiểm thử tải ảnh.

## Luồng thử nghiệm

- Đăng ký bằng email sinh viên có đuôi `.edu.vn`, đăng nhập và cập nhật tên hoặc trường học.
- Đăng tối đa 5 ảnh cho một tin mua bán, trao đổi hoặc cho thuê. Chủ tin có thể đóng và mở lại tin.
- Lọc theo từ khóa, danh mục, khu vực, loại giao dịch và giá. Lưu tin vào tài khoản.
- Nhắn tin theo từng sản phẩm giữa hai người dùng và xem thông báo tin nhắn.

Xác minh sinh viên và đánh giá sau giao dịch thuộc giai đoạn tiếp theo.

## Triển khai

Xem [hướng dẫn DirectAdmin](deploy/directadmin/README.md) cho `https://trananhkiet.id.vn/unishare/` và cấu hình tải ảnh sản phẩm lên ImageKit.
