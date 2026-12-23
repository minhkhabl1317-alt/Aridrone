# ERD - Agri Drone 360

Tài liệu này được lập theo schema trong [`agri_drone_360.sql`](../agri_drone_360.sql), là dump ở thư mục gốc được README khuyến nghị import. Schema này có 26 bảng. Các đường nối trong sơ đồ bên dưới chỉ biểu diễn khóa ngoại được khai báo trong SQL, không suy diễn từ tên cột.

```mermaid
erDiagram
    USERS ||--o| TECHNICIANS : "user_id"
    USERS ||--o{ ORDERS : "user_id"
    TECHNICIANS o|--o{ ORDERS : "technician_id"
    ORDERS ||--o{ ORDER_ITEMS : "order_id"
    PRODUCTS o|--o{ ORDER_ITEMS : "product_id"
    CATEGORIES o|--o{ PRODUCTS : "category_id"
    CATEGORIES o|--o{ VOUCHERS : "category_id"

    USERS ||--o{ DRONE_PROFILES : "user_id"
    USERS o|--o{ DIAGNOSIS_SESSIONS : "user_id"
    DRONE_PROFILES o|--o{ DIAGNOSIS_SESSIONS : "drone_id"
    USERS ||--o{ DRONE_FLIGHT_LOGS : "user_id"
    DRONE_PROFILES ||--o{ DRONE_FLIGHT_LOGS : "drone_id"
    DRONE_PROFILES ||--o{ DRONE_MAINTENANCE : "drone_id"

    USERS ||--o{ SERVICE_REQUESTS : "customer_id"
    TECHNICIANS ||--o{ SERVICE_REQUESTS : "technician_id"
    SERVICE_REQUESTS ||--o{ SERVICE_MESSAGES : "request_id"
    USERS ||--o{ SERVICE_MESSAGES : "sender_id"
    SERVICE_REQUESTS ||--o| TECHNICIAN_LIVE_LOCATIONS : "request_id"
    TECHNICIANS ||--o{ TECHNICIAN_LIVE_LOCATIONS : "technician_id"
    SERVICE_REQUESTS ||--o| TECHNICIAN_REVIEWS : "request_id"
    USERS ||--o{ TECHNICIAN_REVIEWS : "customer_id"
    TECHNICIANS ||--o{ TECHNICIAN_REVIEWS : "technician_id"

    USERS ||--o{ NOTIFICATIONS : "user_id"
    USERS ||--o{ CONSULTATION_REQUESTS : "customer_id"
    PRODUCTS o|--o{ CONSULTATION_REQUESTS : "product_id"
    USERS ||--o{ COMMUNITY_POSTS : "user_id"
    COMMUNITY_POSTS ||--o{ COMMUNITY_COMMENTS : "post_id"
    USERS ||--o{ COMMUNITY_COMMENTS : "user_id"
    COMMUNITY_POSTS ||--o{ COMMUNITY_LIKES : "post_id"
    USERS ||--o{ COMMUNITY_LIKES : "user_id"
```

`||` là đúng một; `o|` là không hoặc một; `o{` là không hoặc nhiều. Với cột FK nullable, bản ghi con có thể chưa gắn bản ghi cha. Các thao tác xóa được cấu hình `CASCADE` hoặc `SET NULL` tùy quan hệ trong SQL.

## Danh mục bảng

| Nhóm | Bảng | Khóa chính | Quan hệ / mục đích |
|---|---|---|---|
| Tài khoản | `users` | `id` | Tài khoản khách hàng, kỹ thuật viên, quản trị viên (`role`). |
| Tài khoản | `technicians` | `id` | Hồ sơ kỹ thuật viên; `user_id` là FK duy nhất tới `users`. |
| Tài khoản | `notifications` | `id` | Thông báo người dùng; FK `user_id` tới `users`. |
| Sản phẩm | `categories` | `id` | Danh mục sản phẩm. |
| Sản phẩm | `products` | `id` | Sản phẩm; FK tùy chọn `category_id` tới `categories`. |
| Sản phẩm | `vouchers` | `id` | Mã giảm giá; FK tùy chọn `category_id` tới `categories`. |
| Đơn hàng | `orders` | `id` | Đơn của khách hàng; FK `user_id` tới `users`, `technician_id` tùy chọn tới `technicians`. |
| Đơn hàng | `order_items` | `id` | Chi tiết đơn; FK `order_id` tới `orders`, `product_id` tùy chọn tới `products`. |
| Đơn hàng | `order_payments` | `id` | Giao dịch thanh toán đơn hàng; có cột `order_id`, `user_id` nhưng dump không khai báo FK. |
| Drone | `drone_profiles` | `id` | Drone thuộc người dùng; FK `user_id` tới `users`. |
| Drone | `diagnosis_sessions` | `id` | Phiên chẩn đoán; FK tùy chọn `user_id` tới `users`, `drone_id` tới `drone_profiles`. |
| Drone | `drone_flight_logs` | `id` | Nhật ký bay/phun; FK `drone_id` tới `drone_profiles`, `user_id` tới `users`. |
| Drone | `drone_maintenance` | `id` | Lịch sử/lịch bảo trì; FK `drone_id` tới `drone_profiles`. |
| Drone / dịch vụ | `diagnoses` | `id` | Kết quả chẩn đoán sửa chữa; có `service_request_id`, `technician_id` nhưng không khai báo FK trong dump. |
| Dịch vụ | `service_requests` | `id` | Yêu cầu sửa chữa; FK `customer_id` tới `users`, `technician_id` tới `technicians`. |
| Dịch vụ | `service_messages` | `id` | Tin nhắn trong yêu cầu; FK `request_id` tới `service_requests`, `sender_id` tới `users`. |
| Dịch vụ | `technician_live_locations` | `request_id` | Vị trí kỹ thuật viên; FK `request_id` tới `service_requests`, `technician_id` tới `technicians`. |
| Dịch vụ | `technician_reviews` | `id` | Đánh giá sau dịch vụ; FK `request_id` (duy nhất) tới `service_requests`, `customer_id` tới `users`, `technician_id` tới `technicians`. |
| Dịch vụ | `service_payments` | `id` | Giao dịch dịch vụ; có `request_id`, `customer_id`, `technician_id` nhưng dump không khai báo FK. |
| Cộng đồng | `community_posts` | `id` | Bài đăng; FK `user_id` tới `users`. |
| Cộng đồng | `community_comments` | `id` | Bình luận; FK `post_id` tới `community_posts`, `user_id` tới `users`. |
| Cộng đồng | `community_likes` | (`post_id`, `user_id`) | Lượt thích; hai cột khóa chính đồng thời là FK tới `community_posts` và `users`. |
| Tư vấn | `consultation_requests` | `id` | Yêu cầu tư vấn; FK `customer_id` tới `users`, `product_id` tùy chọn tới `products`. |
| Thanh toán | `wallet_topups` | `id` | Nạp ví; có `user_id`, `technician_id` nhưng dump không khai báo FK. |
| Cấu hình | `site_settings` | `setting_key` | Cặp khóa-giá trị cấu hình website. |
| Cửa hàng | `stores` | `id` | Thông tin cửa hàng/địa điểm; schema hiện tại không khai báo FK tới bảng khác. |

## Lưu ý về schema

- `database/agri_drone_360.sql` là bản schema rút gọn 20 bảng; README hướng dẫn import một dump ở thư mục gốc và nêu rõ các dump có thể khác nhau. Không import chồng các bản.
- Các cột `*_id` trong `diagnoses`, `order_payments`, `service_payments`, `wallet_topups` có vẻ mang ý nghĩa liên kết nghiệp vụ, nhưng không phải FK vật lý trong dump gốc. Sơ đồ chỉ nối các FK thực sự được khai báo.
- `stores` và `site_settings` hiện đứng độc lập trong schema.

## Kiến trúc MVC

```mermaid
flowchart LR
    CLIENT[Trình duyệt] -->|HTTP request| ENTRY[public/index.php<br/>Front controller]
    ENTRY --> AUTOLOAD[app/Core/Autoload.php<br/>Nạp class App namespace]
    ENTRY --> APP[app/Core/App.php<br/>Khởi tạo và định tuyến]
    APP -->|route -> controller/action| CTRL[app/Controllers/*Controller.php<br/>Điều phối nghiệp vụ]
    CTRL -->|gọi truy vấn / cập nhật| MODEL[app/Models/*.php<br/>Nghiệp vụ dữ liệu]
    MODEL --> DB[app/Config/Database.php<br/>PDO connection]
    DB --> MYSQL[(MySQL: agri_drone_360)]
    MYSQL -->|rows / kết quả| DB
    DB --> MODEL
    MODEL --> CTRL
    CTRL -->|render(view, data)| BASE[app/Core/Controller.php]
    BASE --> LAYOUT[app/Views/layout.php<br/>Layout chung]
    LAYOUT --> VIEW[app/Views/*.php<br/>Giao diện theo trang]
    VIEW -->|HTML response| CLIENT

    CTRL -.->|Auth / session| AUTH[app/Core/Auth.php]
    CTRL -.->|tích hợp khi cần| EXT[PayOS / Goong Maps]
```

`App` ánh xạ `route` sang controller/action. Controller nhận input, điều phối model rồi chọn view; model truy cập dữ liệu qua PDO. `render()` trong controller nền chuẩn bị dữ liệu và đường dẫn view, nạp layout; layout nạp nội dung trang bằng `$viewPath`.

## Luồng xử lý request

Ví dụ request đọc danh sách sản phẩm: `GET /?route=shop&category=pin-nguon`.

```mermaid
sequenceDiagram
    actor U as Người dùng
    participant P as public/index.php
    participant A as App::run()
    participant C as ShopController
    participant M as Product model
    participant D as Database / PDO
    participant SQL as MySQL
    participant V as layout.php + shop.php

    U->>P: GET /?route=shop&category=pin-nguon
    P->>P: Nạp Autoload.php
    P->>A: run()
    A->>A: Thiết lập timezone, kiểm tra bảng payment
    A->>A: Đọc route và tra bảng route
    A->>C: index()
    C->>C: Đọc category, khởi tạo Auth/session
    C->>M: Product::active(...), Product::categories()
    M->>D: Lấy kết nối PDO
    D->>SQL: SELECT products và categories
    SQL-->>D: Kết quả truy vấn
    D-->>M: Các hàng dữ liệu
    M-->>C: Danh sách sản phẩm, danh mục
    C->>V: render('shop', data)
    V->>V: Layout nạp view shop.php
    V-->>U: HTML response
```

Với request ghi dữ liệu, action của controller kiểm tra input/quyền truy cập, gọi model thực hiện lệnh ghi rồi thường redirect sang route khác. Các route thanh toán webhook/return được ánh xạ riêng trong `App`. Nếu request POST tới `/` mà không có `route`, router hiện mặc định chọn `payos_webhook`; route không tồn tại đặt HTTP 404 rồi dispatch về dashboard.