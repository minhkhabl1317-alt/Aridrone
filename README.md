# AGRI DRONE 360

Ứng dụng web hỗ trợ quản lý và sử dụng dịch vụ cho drone nông nghiệp. Dự án được xây dựng bằng PHP theo mô hình MVC, sử dụng MySQL để lưu trữ dữ liệu và tích hợp các dịch vụ bên ngoài như PayOS và Goong Maps.

## Chức năng chính

- Đăng ký, đăng nhập và phân quyền khách hàng, kỹ thuật viên, quản trị viên.
- Quản lý hồ sơ drone và tra cứu/chẩn đoán sự cố.
- Xem sản phẩm, lọc phụ kiện, quản lý giỏ hàng, đặt hàng và gửi yêu cầu tư vấn.
- Tạo và theo dõi yêu cầu dịch vụ; hỗ trợ cập nhật vị trí kỹ thuật viên.
- Quản lý thông báo, tài khoản, sản phẩm, đơn hàng và dịch vụ dành cho quản trị viên/kỹ thuật viên.
- Tích hợp thanh toán PayOS và tra cứu địa chỉ/bản đồ Goong khi cấu hình khóa API.

## Công nghệ

- PHP 8.1 trở lên
- MySQL 8 trở lên hoặc MariaDB tương thích.
- PDO MySQL (`pdo_mysql`).
- cURL được khuyến nghị cho yêu cầu PayOS; mã thanh toán có phương án dự phòng bằng `file_get_contents`.
- Apache/Laragon hoặc PHP built-in server để chạy cục bộ.

## Cài đặt trên Windows/Laragon

1. Cài PHP, MySQL và bật extension `pdo_mysql`. Khởi động MySQL trong Laragon.
2. Tạo database bằng cách import **một** file dump SQL tại thư mục gốc, ví dụ `agri_drone_360.sql`, bằng phpMyAdmin hoặc MySQL client. Các file SQL trong dự án có thể là những bản dump khác nhau; không import chồng nhiều bản vào cùng database.
3. Cấu hình biến môi trường cho PHP. Ví dụ dưới đây áp dụng cho phiên PowerShell hiện tại:

   ```powershell
   $env:AGRI_DB_HOST = "127.0.0.1"
   $env:AGRI_DB_NAME = "agri_drone_360"
   $env:AGRI_DB_USER = "root"
   $env:AGRI_DB_PASSWORD = ""
   ```

   Thay thông tin cho phù hợp với MySQL trên máy. Nếu dùng PHP built-in server, hãy chạy server từ chính cửa sổ PowerShell đã đặt biến môi trường.

4. Từ thư mục gốc dự án, khởi chạy web server:

   ```powershell
   php -S 127.0.0.1:8000 -t public
   ```

5. Mở [http://127.0.0.1:8000](http://127.0.0.1:8000).

Có thể kiểm tra kết nối database bằng `php test_db.php` từ thư mục gốc.

## Tạo tài khoản quản trị

Tài khoản: admin@agridrone.local
Mật khẩu: Admin@12345

Script cũng có thể đặt role quản trị cho tài khoản đã tồn tại có cùng email. Không sử dụng mật khẩu mẫu hoặc thông tin đăng nhập yếu trên môi trường thật.

## Tích hợp API tùy chọn

PayOS đọc các biến môi trường sau:

```text
PAYOS_CLIENT_ID
PAYOS_API_KEY
PAYOS_CHECKSUM_KEY
PAYOS_ENDPOINT
```

`PAYOS_ENDPOINT` thường dùng endpoint chính thức của PayOS. Goong đọc `GOONG_API_KEY` hoặc `AGRI_GOONG_API_KEY`. Hãy cấu hình các biến này trong môi trường chạy PHP; không commit khóa thật lên Git.

## Cấu trúc dự án

```text
public/             Điểm vào web và tài nguyên công khai
app/Core/           Router, controller nền, autoload, xác thực và tiện ích
app/Controllers/    Xử lý request và điều phối luồng ứng dụng
app/Models/         Truy vấn dữ liệu và nghiệp vụ gắn với dữ liệu
app/Views/          Giao diện PHP được render từ controller
app/Config/         Cấu hình database và dịch vụ tích hợp
config/             Cấu hình thanh toán
database/           SQL dump, migration và script tạo tài khoản mẫu
payment/            Endpoint callback/thanh toán
public/uploads/     Tệp tải lên của ứng dụng
```

Request web đi vào `public/index.php`; `App` ánh xạ tham số `route` tới controller. Ví dụ: `/?route=shop`, `/?route=diagnosis` hoặc `/?route=service`.

## Bảo mật trước khi triển khai

- Một số file cấu hình hiện có giá trị dự phòng cho khóa PayOS/Goong. Trước khi đưa mã nguồn lên Git công khai hoặc triển khai thật, hãy thu hồi/thay khóa nếu đó là thông tin đang hoạt động, bỏ giá trị bí mật khỏi mã nguồn và chỉ đọc từ biến môi trường.
- Giới hạn domain/quota cho khóa Goong; khóa được dùng ở phía trình duyệt có thể bị người dùng xem.
- Dùng HTTPS, mật khẩu database riêng, và không dùng dữ liệu/tài khoản mẫu trên môi trường production.
- Đặt cấu hình web server trỏ document root vào `public/` để không công khai mã nguồn, file SQL hoặc cấu hình.
