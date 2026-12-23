$root = 'c:\Chuyên đề Php\Nhóm 11\agri-drone-3601-mvc-php\agri-drone-3601-mvc-php'
$out = Join-Path $root 'Báo cáo Agri Drone 360.docx'
$zipOut = [System.IO.Path]::ChangeExtension($out, '.zip')
$tmp = Join-Path $root 'report_tmp'

if (Test-Path $tmp) { Remove-Item $tmp -Recurse -Force }
New-Item -ItemType Directory -Path $tmp -Force | Out-Null
New-Item -ItemType Directory -Path (Join-Path $tmp 'word') -Force | Out-Null
New-Item -ItemType Directory -Path (Join-Path $tmp '_rels') -Force | Out-Null
New-Item -ItemType Directory -Path (Join-Path $tmp 'docProps') -Force | Out-Null

$paragraphs = @(
    '<w:p><w:pPr><w:jc w:val="center"/></w:pPr><w:r><w:rPr><w:b/><w:sz w:val="26"/></w:rPr><w:t>TRƯỜNG ĐẠI HỌC ...</w:t></w:r></w:p>',
    '<w:p><w:pPr><w:jc w:val="center"/></w:pPr><w:r><w:rPr><w:b/><w:sz w:val="26"/></w:rPr><w:t>KHOA ...</w:t></w:r></w:p>',
    '<w:p><w:pPr><w:jc w:val="center"/></w:pPr><w:r><w:rPr><w:b/><w:sz w:val="32"/></w:rPr><w:t>ĐỒ ÁN MÔN HỌC</w:t></w:r></w:p>',
    '<w:p><w:pPr><w:jc w:val="center"/></w:pPr><w:r><w:rPr><w:b/><w:sz w:val="30"/></w:rPr><w:t>ĐỀ TÀI: XÂY DỰNG WEBSITE THƯƠNG MẠI ĐIỆN TỬ CHO DỊCH VỤ DRONE NÔNG NGHIỆP AGRI DRONE 360</w:t></w:r></w:p>',
    '<w:p/>',
    '<w:p><w:pPr><w:jc w:val="left"/></w:pPr><w:r><w:rPr><w:b/></w:rPr><w:t>Giảng viên hướng dẫn: ...</w:t></w:r></w:p>',
    '<w:p><w:pPr><w:jc w:val="left"/></w:pPr><w:r><w:rPr><w:b/></w:rPr><w:t>Sinh viên thực hiện: ...</w:t></w:r></w:p>',
    '<w:p><w:pPr><w:jc w:val="left"/></w:pPr><w:r><w:rPr><w:b/></w:rPr><w:t>Lớp: ...</w:t></w:r></w:p>',
    '<w:p><w:pPr><w:jc w:val="left"/></w:pPr><w:r><w:rPr><w:b/></w:rPr><w:t>Khóa: ...</w:t></w:r></w:p>',
    '<w:p/>',
    '<w:p><w:pPr><w:jc w:val="center"/></w:pPr><w:r><w:rPr><w:b/></w:rPr><w:t>TP. HỒ CHÍ MINH, THÁNG ... NĂM ...</w:t></w:r></w:p>',
    '<w:p/>',
    '<w:p><w:pPr><w:jc w:val="center"/></w:pPr><w:r><w:rPr><w:b/><w:sz w:val="28"/></w:rPr><w:t>LỜI MỞ ĐẦU</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>Trong bối cảnh nền nông nghiệp hiện đại ngày càng phụ thuộc nhiều vào công nghệ và hiệu quả vận hành, các giải pháp tự động hóa, theo dõi và quản lý dịch vụ liên quan đến drone nông nghiệp đang trở thành xu hướng tất yếu. Dự án Agri Drone 360 nhằm hỗ trợ người dùng trong việc quản lý hồ sơ drone, đặt dịch vụ kỹ thuật, chẩn đoán sự cố, xem sản phẩm và theo dõi tiến độ xử lý từ phía kỹ thuật viên và quản trị viên.</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>Đề tài này được xây dựng theo mô hình MVC với PHP và MySQL, tập trung vào việc xây dựng một hệ thống web hỗ trợ quy trình quản lý, đặt hàng, tư vấn, thanh toán và giám sát dịch vụ drone nông nghiệp. Hệ thống không dừng ở việc cung cấp giao diện người dùng mà còn tích hợp các yếu tố nghiệp vụ như xác thực, phân quyền, notification, tracking vị trí kỹ thuật viên và xử lý thanh toán qua PayOS.</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>Với các chức năng chính như đăng ký/đăng nhập, quản lý hồ sơ drone, chẩn đoán sự cố, quản lý cửa hàng và giỏ hàng, giám sát dịch vụ và tích hợp bản đồ Goong, hệ thống tạo ra một môi trường quản lý tích hợp cho cả khách hàng, kỹ thuật viên, quản trị viên và các bên liên quan.</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>Nhóm thực hiện lựa chọn đề tài này để nghiên cứu và triển khai một hệ thống thực tế, phù hợp với mô hình doanh nghiệp và khả năng mở rộng trong tương lai, đồng thời tạo nền tảng cho các hướng phát triển tiếp theo như tích hợp AI chẩn đoán, báo cáo phân tích, tối ưu hóa định tuyến kỹ thuật viên và mở rộng đối tác.</w:t></w:r></w:p>',
    '<w:p/>',
    '<w:p><w:pPr><w:jc w:val="center"/></w:pPr><w:r><w:rPr><w:b/><w:sz w:val="28"/></w:rPr><w:t>MỤC LỤC</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>Chương 1. Giới thiệu ................................................................................ 1</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>Chương 2. Phân tích và yêu cầu hệ thống .............................................. 5</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>Chương 3. Thiết kế hệ thống ................................................................. 11</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>Chương 4. Cài đặt và kiểm thử .............................................................. 19</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>Chương 5. Kết luận ................................................................................... 27</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>Phụ lục ..................................................................................................... 31</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>Tài liệu tham khảo .................................................................................. 33</w:t></w:r></w:p>',
    '<w:p/>',
    '<w:p><w:pPr><w:jc w:val="center"/></w:pPr><w:r><w:rPr><w:b/><w:sz w:val="28"/></w:rPr><w:t>CHƯƠNG 1</w:t></w:r></w:p>',
    '<w:p><w:pPr><w:jc w:val="center"/></w:pPr><w:r><w:rPr><w:b/><w:sz w:val="26"/></w:rPr><w:t>GIỚI THIỆU</w:t></w:r></w:p>',
    '<w:p><w:r><w:rPr><w:b/></w:rPr><w:t>1.1. Lý do chọn đề tài</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>Doanh nghiệp và người dùng trong lĩnh vực nông nghiệp đang ngày càng cần một hệ thống có khả năng quản lý dữ liệu, theo dõi vị trí kỹ thuật viên, xử lý sự cố và hỗ trợ thanh toán online trên cùng một nền tảng. Trong thực tế, các hoạt động liên quan đến drone trong nông nghiệp thường tản mạn và thiếu sự kết nối giữa các quy trình: mua phụ kiện, đặt dịch vụ, theo dõi tiến độ, chẩn đoán sự cố, báo cáo, thanh toán và đánh giá kỹ thuật viên.</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>Agri Drone 360 được xây dựng như một giải pháp web tập trung vào việc thống nhất quy trình nghiệp vụ của hệ thống drone nông nghiệp. Thay vì vận hành trên nhiều công cụ rời rạc, dự án cung cấp một giao diện duy nhất cho khách hàng, kỹ thuật viên và quản trị viên, giúp tiết kiệm thời gian, nâng cao độ tin cậy và dễ dàng mở rộng trong giai đoạn tiếp theo.</w:t></w:r></w:p>',
    '<w:p><w:r><w:rPr><w:b/></w:rPr><w:t>1.2. Mục tiêu đề tài</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>- Xây dựng hệ thống web thương mại điện tử cho dịch vụ drone nông nghiệp theo mô hình MVC.</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>- Cung cấp chức năng quản lý hồ sơ drone, chẩn đoán sự cố và đặt lịch dịch vụ.</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>- Phân quyền người dùng theo vai trò: khách hàng, kỹ thuật viên, quản trị viên.</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>- Tích hợp thanh toán PayOS và định vị địa lý bằng Goong Maps.</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>- Tạo nền tảng cho việc nâng cấp mô hình AI chẩn đoán trong tương lai.</w:t></w:r></w:p>',
    '<w:p><w:r><w:rPr><w:b/></w:rPr><w:t>1.3. Phạm vi nghiên cứu</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>Phạm vi nghiên cứu của đề tài bao gồm xây dựng phần mềm web quản lý thông tin drone, sản phẩm, dịch vụ, giỏ hàng, thanh toán, xử lý yêu cầu dịch vụ và báo cáo thống kê. Hệ thống chưa tập trung vào việc triển khai máy học phức tạp mà ưu tiên tối ưu hóa quy trình nghiệp vụ và tính sử dụng thực tiễn.</w:t></w:r></w:p>',
    '<w:p><w:r><w:rPr><w:b/></w:rPr><w:t>1.4. Đối tượng và người dùng</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>- Khách hàng: đăng ký, xem sản phẩm, đặt hàng, đặt lịch dịch vụ, theo dõi tiến độ, thanh toán.</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>- Kỹ thuật viên: tiếp nhận yêu cầu, cập nhật vị trí, theo dõi giao việc, xử lý sự cố.</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>- Quản trị viên: quản lý người dùng, đơn hàng, dịch vụ, sản phẩm, tài khoản và hệ thống thông báo.</w:t></w:r></w:p>',
    '<w:p/>',
    '<w:p><w:pPr><w:jc w:val="center"/></w:pPr><w:r><w:rPr><w:b/><w:sz w:val="28"/></w:rPr><w:t>CHƯƠNG 2</w:t></w:r></w:p>',
    '<w:p><w:pPr><w:jc w:val="center"/></w:pPr><w:r><w:rPr><w:b/><w:sz w:val="26"/></w:rPr><w:t>PHÂN TÍCH VÀ YÊU CẦU HỆ THỐNG</w:t></w:r></w:p>',
    '<w:p><w:r><w:rPr><w:b/></w:rPr><w:t>2.1. Tổng quan hệ thống</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>Hệ thống Agri Drone 360 được triển khai theo kiến trúc MVC, trong đó Router quyết định route tương ứng với controller, controller điều phối logic, model thao tác với database và view hiển thị giao diện. Cấu trúc này giúp tách rõ các tầng và dễ dàng mở rộng chức năng ở từng module.</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>Mỗi vai trò trong hệ thống đều có nghiệp vụ riêng biệt: khách hàng có thể tìm kiếm, đặt hàng, yêu cầu dịch vụ và theo dõi trạng thái; kỹ thuật viên có thể xem danh sách yêu cầu và cập nhật vị trí; quản trị viên có quyền quản lý nội dung hệ thống, người dùng, sản phẩm và thông báo.</w:t></w:r></w:p>',
    '<w:p><w:r><w:rPr><w:b/></w:rPr><w:t>2.2. Yêu cầu chức năng</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>- Đăng ký, đăng nhập, đăng xuất và phân quyền tổng hợp dựa trên role.</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>- Quản lý hồ sơ drone và chẩn đoán sự cố dựa trên các quy tắc nghiệp vụ.</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>- Quản lý sản phẩm, giỏ hàng và thanh toán online.</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>- Tạo và theo dõi request dịch vụ kỹ thuật; cập nhật vị trí technician trên bản đồ.</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>- Gửi thông báo và quản lý nội dung theo từng đối tượng.</w:t></w:r></w:p>',
    '<w:p><w:r><w:rPr><w:b/></w:rPr><w:t>2.3. Yêu cầu phi chức năng</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>Hệ thống cần đảm bảo bảo mật thông tin người dùng, xử lý request thời gian thực ở mức cơ bản, giao tiếp ổn định với MySQL và API bên ngoài, đồng thời tối ưu khả năng mở rộng và bảo trì trong thời gian dài. Cấu hình biến môi trường cho database và API cần được quản lý an toàn.</w:t></w:r></w:p>',
    '<w:p/>',
    '<w:p><w:pPr><w:jc w:val="center"/></w:pPr><w:r><w:rPr><w:b/><w:sz w:val="28"/></w:rPr><w:t>CHƯƠNG 3</w:t></w:r></w:p>',
    '<w:p><w:pPr><w:jc w:val="center"/></w:pPr><w:r><w:rPr><w:b/><w:sz w:val="26"/></w:rPr><w:t>THIẾT KẾ HỆ THỐNG</w:t></w:r></w:p>',
    '<w:p><w:r><w:rPr><w:b/></w:rPr><w:t>3.1. Kiến trúc MVC</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>Kiến trúc MVC là cốt lõi của dự án. Tầng Controller chịu trách nhiệm xử lý request từ trình duyệt; Model truy vấn dữ liệu và thực hiện các nghiệp vụ cần thiết; View hiển thị nội dung trên giao diện. Cách tổ chức này giúp dễ mở rộng thêm controller mới mà không làm ảnh hưởng đến phần còn lại của hệ thống.</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>Trong ứng dụng hiện tại, các controller chính bao gồm AuthController, DashboardController, DiagnosisController, ShopController, ServiceController, TechnicianController, AdminController, NotificationController và DroneController. Hệ thống router trong App.php định tuyến theo route, ví dụ dashboard, diagnosis, shop, cart, checkout, technician, admin và payos_return.</w:t></w:r></w:p>',
    '<w:p><w:r><w:rPr><w:b/></w:rPr><w:t>3.2. Thiết kế dữ liệu</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>Hệ thống sử dụng MySQL với nhiều bảng chính như users, technicians, drone_profiles, diagnosis, products, services, orders, notifications, vouchers, payments và site_settings. Cấu trúc dữ liệu này cho phép lưu trữ đồng thời thông tin người dùng, drone, dịch vụ, đơn hàng và các luồng thanh toán.</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>Việc tách dữ liệu theo module giúp quản trị dễ theo dõi trạng thái và người dùng không cần truy cập trực tiếp dữ liệu gốc. Hệ thống cũng hỗ trợ migration để bổ sung cột và dữ liệu cần thiết cho từng giai đoạn phát triển.</w:t></w:r></w:p>',
    '<w:p><w:r><w:rPr><w:b/></w:rPr><w:t>3.3. Tích hợp API và dịch vụ bên ngoài</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>Hệ thống tích hợp PayOS để xử lý thanh toán online và Goong Maps để hỗ trợ vị trí và định tuyến. Câu hình API được đọc từ biến môi trường nên dự án có thể quản lý thông tin nhạy cảm hơn và dễ triển khai trên nhiều môi trường khác nhau.</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>Điểm mạnh của mô hình tích hợp này là hệ thống có thể mở rộng thêm các dịch vụ bên ngoài mà không cần viết lại toàn bộ logic nghiệp vụ. Đây là yếu tố quan trọng khi ứng dụng cần kết nối nhiều dịch vụ trong tương lai.</w:t></w:r></w:p>',
    '<w:p/>',
    '<w:p><w:pPr><w:jc w:val="center"/></w:pPr><w:r><w:rPr><w:b/><w:sz w:val="28"/></w:rPr><w:t>CHƯƠNG 4</w:t></w:r></w:p>',
    '<w:p><w:pPr><w:jc w:val="center"/></w:pPr><w:r><w:rPr><w:b/><w:sz w:val="26"/></w:rPr><w:t>CÀI ĐẶT VÀ KIỂM THỬ</w:t></w:r></w:p>',
    '<w:p><w:r><w:rPr><w:b/></w:rPr><w:t>4.1. Cài đặt môi trường</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>Để chạy dự án, cần cài đặt PHP 8.1+, MySQL/MariaDB và bật extension pdo_mysql. Sau đó import file SQL gốc vào database, cấu hình biến môi trường và khởi động web server từ thư mục public bằng lệnh: php -S 127.0.0.1:8000 -t public.</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>Đặc biệt, các thông số như host database, tên database và khóa API cần được đặt trong môi trường chạy ứng dụng. Dự án đã lưu trữ các thông tin chủ yếu trong app/Config và config/payment.php, giúp cấu hình tương đối rõ ràng.</w:t></w:r></w:p>',
    '<w:p><w:r><w:rPr><w:b/></w:rPr><w:t>4.2. Kịch bản kiểm thử</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>- Kiểm tra đăng ký tài khoản mới với vai trò khách hàng và kỹ thuật viên.</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>- Kiểm tra đăng nhập và phân quyền theo role ADMIN, TECHNICIAN, CUSTOMER.</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>- Kiểm tra tiến trình chọn sản phẩm, đưa vào giỏ, thanh toán và callback từ PayOS.</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>- Kiểm tra dịch vụ kỹ thuật, gọi vị trí, cập nhật trạng thái và thông báo.</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>- Kiểm tra luồng quản trị, CRUD sản phẩm, đơn hàng và thông báo quản trị.</w:t></w:r></w:p>',
    '<w:p><w:r><w:rPr><w:b/></w:rPr><w:t>4.3. Kết quả đạt được</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>Dự án đã triển khai được hầu hết quy trình chính của một hệ thống thương mại điện tử cho drone nông nghiệp. Giao diện hoạt động theo mô hình MVC, dữ liệu lưu trữ ổn định trên MySQL, các tính năng cơ bản đều được tổ chức rõ ràng và có tính sẵn sàng cho giai đoạn nâng cấp.</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>Điểm mạnh lớn nhất của dự án nằm ở việc kết hợp được nhiều chủ đề: thương mại điện tử, dịch vụ kỹ thuật, định vị địa lý và thanh toán online trên cùng một nền tảng. Đây là lợi thế quan trọng nếu dự án được tiếp tục phát triển thành hệ thống thực tế hơn nữa.</w:t></w:r></w:p>',
    '<w:p/>',
    '<w:p><w:pPr><w:jc w:val="center"/></w:pPr><w:r><w:rPr><w:b/><w:sz w:val="28"/></w:rPr><w:t>KẾT LUẬN</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>Agri Drone 360 là một dự án ứng dụng web trong lĩnh vực nông nghiệp hiện đại, tập trung vào việc cung cấp nền tảng quản lý dịch vụ và thương mại cho drone nông nghiệp. Hệ thống giải quyết được các bài toán cơ bản như quản lý người dùng, sản phẩm, dịch vụ, thanh toán, giao việc kỹ thuật, thông báo và chẩn đoán sự cố.</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>Với mô hình MVC, cấu trúc dữ liệu rõ ràng, khả năng mở rộng cao và tích hợp API bên ngoài, dự án có tiềm năng mang lại giá trị thực tiễn cho người dùng và doanh nghiệp trong lĩnh vực nông nghiệp. Trong tương lai, nhóm có thể phát triển thêm tính năng AI chẩn đoán hình ảnh, phân tích dữ liệu theo thời gian, báo cáo doanh thu và tối ưu hóa lộ trình kỹ thuật viên.</w:t></w:r></w:p>',
    '<w:p/>',
    '<w:p><w:pPr><w:jc w:val="center"/></w:pPr><w:r><w:rPr><w:b/><w:sz w:val="28"/></w:rPr><w:t>TÀI LIỆU THAM KHẢO</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>[1] PHP Manual. https://www.php.net/manual</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>[2] MySQL 8.0 Reference Manual. https://dev.mysql.com/doc/</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>[3] PayOS Documentation. https://payos.vn/</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>[4] Goong Maps Documentation. https://www.goong.io/</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>[5] Application Security: Secure Coding Practices, OWASP Foundation.</w:t></w:r></w:p>',
    '<w:p/>',
    '<w:p><w:pPr><w:jc w:val="center"/></w:pPr><w:r><w:rPr><w:b/><w:sz w:val="28"/></w:rPr><w:t>PHỤ LỤC</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>1. Hình ảnh giao diện chính: Dashboard, trang chủ, điền thông tin, quản lý kỹ thuật viên, trang dịch vụ.</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>2. Mẫu cấu trúc project: public, app/Core, app/Controllers, app/Models, app/Views, database, config.</w:t></w:r></w:p>',
    '<w:p><w:r><w:t>3. Danh sách tài khoản mẫu: admin@agridrone.local / Admin@12345.</w:t></w:r></w:p>'
)

$bodyXml = $paragraphs -join ''
$docXml = @"
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:document xmlns:wpc="http://schemas.microsoft.com/office/word/2010/wordprocessingCanvas" xmlns:mc="http://schemas.openxmlformats.org/markup-compatibility/2006" xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships" xmlns:m="http://schemas.openxmlformats.org/officeDocument/2006/math" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:wp14="http://schemas.microsoft.com/office/word/2010/wordprocessingDrawing" xmlns:wp="http://schemas.openxmlformats.org/drawingml/2006/wordprocessingDrawing" xmlns:w10="urn:schemas-microsoft-com:office:word" xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main" xmlns:w14="http://schemas.microsoft.com/office/word/2010/wordml" xmlns:w15="http://schemas.microsoft.com/office/word/2012/wordml" xmlns:w16se="http://schemas.microsoft.com/office/word/2015/wordml/symex" xmlns:wpg="http://schemas.microsoft.com/office/word/2010/wordprocessingGroup" xmlns:wpi="http://schemas.microsoft.com/office/word/2010/wordprocessingInk" xmlns:wne="http://schemas.microsoft.com/office/word/2006/wordml" xmlns:wps="http://schemas.microsoft.com/office/word/2010/wordprocessingShape" mc:Ignorable="w14 w15 w16se wp14">
  <w:body>
    $bodyXml
    <w:sectPr>
      <w:pgSz w:w="11906" w:h="16838"/>
      <w:pgMar w:top="1440" w:right="1440" w:bottom="1440" w:left="2160" w:header="720" w:footer="720" w:gutter="0"/>
    </w:sectPr>
  </w:body>
</w:document>
"@

$stylesXml = @"
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:styles xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">
  <w:style w:type="paragraph" w:default="1" w:styleId="Normal">
    <w:name w:val="Normal"/>
    <w:qFormat/>
    <w:rPr>
      <w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman" w:cs="Times New Roman"/>
      <w:sz w:val="26"/>
      <w:szCs w:val="26"/>
    </w:rPr>
  </w:style>
  <w:style w:type="paragraph" w:styleId="Heading1">
    <w:name w:val="heading 1"/>
    <w:basedOn w:val="Normal"/>
    <w:next w:val="Normal"/>
    <w:qFormat/>
    <w:rPr>
      <w:b/>
      <w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/>
      <w:sz w:val="32"/>
    </w:rPr>
  </w:style>
  <w:style w:type="paragraph" w:styleId="Heading2">
    <w:name w:val="heading 2"/>
    <w:basedOn w:val="Normal"/>
    <w:next w:val="Normal"/>
    <w:qFormat/>
    <w:rPr>
      <w:b/>
      <w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/>
      <w:sz w:val="28"/>
    </w:rPr>
  </w:style>
</w:styles>
"@

$coreXml = @"
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<cp:coreProperties xmlns:cp="http://schemas.openxmlformats.org/package/2006/metadata/core-properties" xmlns:dc="http://purl.org/dc/elements/1.1/" xmlns:dcterms="http://purl.org/dc/terms/" xmlns:dcmitype="http://purl.org/dc/dcmitype/" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">
  <dc:title>Báo cáo Agri Drone 360</dc:title>
  <dc:creator>Nhóm 11</dc:creator>
  <cp:lastModifiedBy>Nhóm 11</cp:lastModifiedBy>
  <dcterms:created xsi:type="dcterms:W3CDTF">2026-10-14T00:00:00Z</dcterms:created>
  <dcterms:modified xsi:type="dcterms:W3CDTF">2026-10-14T00:00:00Z</dcterms:modified>
</cp:coreProperties>
"@

$appXml = @"
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Properties xmlns="http://schemas.openxmlformats.org/officeDocument/2006/extended-properties" xmlns:vt="http://schemas.openxmlformats.org/officeDocument/2006/docPropsVTypes">
  <Application>Microsoft Office Word</Application>
  <DocSecurity>0</DocSecurity>
  <ScaleCrop>false</ScaleCrop>
  <HeadingPairs>
    <vt:vector size="2" baseType="variant">
      <vt:variant><vt:lpstr>Title</vt:lpstr></vt:variant>
      <vt:variant><vt:i4>1</vt:i4></vt:variant>
    </vt:vector>
  </HeadingPairs>
  <TitlesOfParts>
    <vt:vector size="1" baseType="lpstr">
      <vt:lpstr>Báo cáo Agri Drone 360</vt:lpstr>
    </vt:vector>
  </TitlesOfParts>
  <Company>Agri Drone 360</Company>
  <LinksUpToDate>false</LinksUpToDate>
  <SharedDoc>false</SharedDoc>
  <HyperlinksChanged>false</HyperlinksChanged>
  <AppVersion>16.0000</AppVersion>
</Properties>
"@

$contentTypes = @"
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
  <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
  <Default Extension="xml" ContentType="application/xml"/>
  <Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>
  <Override PartName="/word/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.styles+xml"/>
  <Override PartName="/docProps/core.xml" ContentType="application/vnd.openxmlformats-package.core-properties+xml"/>
  <Override PartName="/docProps/app.xml" ContentType="application/vnd.openxmlformats-officedocument.extended-properties+xml"/>
</Types>
"@

$relsXml = @"
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>
  <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/package/2006/relationships/metadata/core-properties" Target="docProps/core.xml"/>
  <Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/extended-properties" Target="docProps/app.xml"/>
</Relationships>
"@

if (Test-Path $out) { Remove-Item $out -Force }

[System.IO.File]::WriteAllText((Join-Path $tmp '[Content_Types].xml'), $contentTypes, [System.Text.UTF8Encoding]::new($false))
[System.IO.File]::WriteAllText((Join-Path $tmp '_rels/.rels'), $relsXml, [System.Text.UTF8Encoding]::new($false))
[System.IO.File]::WriteAllText((Join-Path $tmp 'docProps/core.xml'), $coreXml, [System.Text.UTF8Encoding]::new($false))
[System.IO.File]::WriteAllText((Join-Path $tmp 'docProps/app.xml'), $appXml, [System.Text.UTF8Encoding]::new($false))
[System.IO.File]::WriteAllText((Join-Path $tmp 'word/document.xml'), $docXml, [System.Text.UTF8Encoding]::new($false))
[System.IO.File]::WriteAllText((Join-Path $tmp 'word/styles.xml'), $stylesXml, [System.Text.UTF8Encoding]::new($false))

Compress-Archive -Path (Join-Path $tmp '*') -DestinationPath $zipOut -Force
Remove-Item $tmp -Recurse -Force
Move-Item $zipOut $out -Force

Write-Output "Created: $out"
Get-Item $out | Select-Object FullName, Length
