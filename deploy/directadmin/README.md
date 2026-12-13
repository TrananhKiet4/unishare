# Triển khai UniShare trên DataOnline

UniShare phục vụ tại `https://trananhkiet.id.vn/unishare/`. Gói triển khai tách mã Laravel khỏi thư mục web và nạp thư viện Composer từ một tệp nén để dùng ít inode trên hosting chung.

## Đặt tệp trong DirectAdmin

Giải nén gói tại `domains/trananhkiet.id.vn`. Kiểm tra hai thư mục sau.

| Thư mục | Nội dung |
| --- | --- |
| `unishare-app` | Laravel, `vendor.zip`, cấu hình, `storage` và tệp cài MariaDB |
| `public_html/unishare` | `index.php`, `.htaccess` và tài nguyên công khai của UniShare |

PHP cần phiên bản 8.2 trở lên với `pdo_mysql`, `curl`, `fileinfo`, `mbstring`, `openssl`, `phar` và `zlib`. Web server cần quyền đọc `unishare-app` và ghi vào `unishare-app/storage` cùng `unishare-app/bootstrap/cache`. Giữ quy tắc định tuyến của web thiệp mời tại `public_html/.htaccess`.

## Tạo cơ sở dữ liệu riêng

1. Tạo database MariaDB và tài khoản riêng cho UniShare trong MySQL Management.
2. Với database trống, nhập `unishare-app/deploy/directadmin/unishare-install.sql` bằng phpMyAdmin. Nếu dùng CLI PHP, chạy `php artisan migrate --force` từ `unishare-app`.
3. Sao chép `unishare-app/deploy/directadmin/.env.production.example` thành `unishare-app/.env` và điền thông tin database. Đặt `APP_KEY` bằng một khóa mới tạo với `php artisan key:generate --show`. Giữ nguyên khóa này khi cập nhật.

## Kết nối ImageKit

Đặt `IMAGEKIT_PRIVATE_KEY` trong `unishare-app/.env`. Khóa cần quyền tải ảnh và xóa ảnh để thu hồi ảnh nếu đăng tin thất bại. Ảnh sản phẩm nằm trong thư mục `/unishare/listings` của ImageKit. Tệp cấu hình mẫu dùng `LISTING_IMAGE_STORAGE=imagekit`.

Khi cập nhật bản đã cài, giữ `.env` và `storage`. Áp dụng migration mới trên database UniShare và chạy `php artisan optimize:clear` nếu đã bật cache cấu hình hoặc route.

## Tự động triển khai từ `main`

GitHub Actions chạy kiểm thử, đóng gói Laravel cùng thư viện Composer và cập nhật nhánh `dataonline-release`. Git Manager tải hai tệp bản phát hành vào `domains/trananhkiet.id.vn/unishare-incoming`, bên ngoài `public_html`.

1. Cài `release.php` vào `unishare-app/deploy/directadmin/`. Cài `index.php` và bản `.htaccess` từ `subdirectory.htaccess` vào `public_html/unishare/`.
2. Tạo thư mục `unishare-incoming` cạnh `unishare-app`. Trong Git Manager, tạo bản sao từ `https://github.com/TrananhKiet4/unishare.git`. Chọn nhánh deploy `dataonline-release` và đặt thư mục đích là `domains/trananhkiet.id.vn/unishare-incoming`. Nếu chưa thấy nhánh, để workflow tạo nhánh rồi bấm **Fetch** trong Git Manager.
3. Lưu URL webhook của bản sao Git vào Actions Secret `DATAONLINE_GIT_WEBHOOK` trong repo GitHub. Chạy workflow `Deploy UniShare to DataOnline` trên `main` để kiểm tra lần đầu.

Hosting kiểm tra SHA-256 của tệp nén, chạy migration trên database UniShare, rồi chọn bản phát hành mới. Các bản phát hành dùng chung `.env` và `storage` trong `unishare-app`. Workflow chỉ báo thành công khi `/unishare/up` trả về đúng commit qua header `X-UniShare-Release` và trang Khám phá tải được. Viết migration tương thích với bản đang phục vụ trong thời gian chuyển phiên bản.

## Kiểm tra

- Mở `https://trananhkiet.id.vn/unishare/up`, sau đó mở trang Khám phá và Đăng ký dưới cùng đường dẫn.
- Đăng nhập bằng tài khoản thử của UniShare, tải thử một ảnh và kiểm tra ảnh trong Media Library của ImageKit.
- Mở trang chính của web thiệp mời để xác nhận nó vẫn hoạt động.
