# Goong Maps API

Thư mục này tập hợp phần cấu hình và mô tả tích hợp Goong Maps API của dự án Agri-Drone 360.

## Nội dung

- `Goong.php`: mẫu lớp PHP đọc API key từ biến môi trường và tra cứu tọa độ địa chỉ bằng Geocoding API. Mẫu không chứa API key thật.

## Cấu hình API key

Đặt biến môi trường `GOONG_API_KEY` hoặc `AGRI_GOONG_API_KEY` cho tiến trình PHP/Laragon, sau đó khởi động lại dịch vụ web. Không đưa khóa thật lên Git hoặc gửi qua nơi công khai.

Ví dụ giá trị cần cấu hình (thay bằng khóa của bạn ở máy cục bộ):

```text
GOONG_API_KEY=YOUR_GOONG_API_KEY
```

Dự án hiện đọc khóa bằng `getenv()`; chỉ tạo file `.env` sẽ không tự cấu hình biến này nếu chưa cài và khởi tạo thư viện đọc `.env`.

## API được dự án sử dụng

- `Geocode`: chuyển địa chỉ thành tọa độ và tra cứu địa chỉ từ tọa độ.
- `Place/AutoComplete`: gợi ý địa điểm khi nhập địa chỉ.
- `Place/Detail`: lấy thông tin chi tiết của địa điểm đã chọn.
- `Direction`: tính đường đi giữa kỹ thuật viên và khách hàng.

Các phần tích hợp chính nằm tại `app/Config/Goong.php`, `app/Views/service.php`, `app/Views/layout.php`, `app/Views/dashboard.php` và `app/Views/technician/index.php`.

## Lưu ý bảo mật

API key được gửi từ trình duyệt trong một số yêu cầu nên người dùng có thể xem được key qua DevTools. Hãy giới hạn domain được phép sử dụng, bật quota phù hợp và không dùng key này cho dịch vụ nhạy cảm. Nếu key đã được chia sẻ công khai, hãy tạo key mới và thu hồi key cũ trong Goong.
