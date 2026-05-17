# QlyThuVien - Hệ Thống Quản Lý Thư Viện Và Bán Sách Trực Tuyến

> **Nền tảng quản lý sách và bán sách trực tuyến hiện đại, được xây dựng bằng Laravel 13 với các tính năng thương mại điện tử toàn diện.**

---

## 📋 Mục Lục

- [Giới thiệu](#-giới-thiệu)
- [Tính năng chính](#-tính-năng-chính)
- [Yêu cầu hệ thống](#-yêu-cầu-hệ-thống)
- [Cài đặt](#-cài-đặt)
- [Cấu trúc dự án](#-cấu-trúc-dự-án)
- [Các Model và Quan hệ](#-các-model-và-quan-hệ)
- [Hướng dẫn sử dụng](#-hướng-dẫn-sử-dụng)
- [API Endpoints](#-api-endpoints)
- [Tính năng Chatbot AI](#-tính-năng-chatbot-ai)
- [Hệ thống Email](#-hệ-thống-email)
- [Hệ thống Quản trị](#-hệ-thống-quản-trị)
- [Đóng góp](#-đóng-góp)
- [Giấy phép](#-giấy-phép)

---

## 🎯 Giới thiệu

**QlyThuVien** là một ứng dụng web toàn diện cho phép người dùng duyệt, tìm kiếm, mua sách trực tuyến với giao diện thân thiện. Ứng dụng được trang bị:

- **Hệ thống quản lý sách** với danh mục linh hoạt
- **Giỏ hàng thông minh** và quản lý đơn hàng
- **Chatbot AI** giúp gợi ý sách dựa trên sở thích người dùng
- **Hệ thống tài khoản** với xác thực email và quên mật khẩu
- **Bảng điều khiển quản trị** cho nhân viên và quản lý
- **Hệ thống email tự động** cho các thông báo đơn hàng
- **Giao diện hiện đại** với Tailwind CSS

Dự án này được phát triển trên **Laravel 13** - framework PHP hiện đại nhất.

---

## ✨ Tính năng chính

### 👥 Cho Khách hàng:
- ✅ Duyệt danh sách sách với phân loại
- ✅ Tìm kiếm sách với gợi ý tự động (Autocomplete)
- ✅ Xem chi tiết sách, đọc bình luận
- ✅ Thêm sách vào giỏ hàng
- ✅ Đặt hàng với thông tin giao hàng
- ✅ Theo dõi trạng thái đơn hàng
- ✅ Quản lý tài khoản cá nhân
- ✅ Xác thực email qua OTP
- ✅ Đặt lại mật khẩu quên
- ✅ Chatbot AI gợi ý sách thông minh

### 🛠️ Cho Quản trị viên:
- 📊 Bảng điều khiển (Dashboard) với thống kê
- 📚 Quản lý kho sách (thêm, sửa, xóa, cập nhật giá)
- 🏷️ Quản lý danh mục sách
- 👨‍💼 Quản lý tài khoản người dùng
- 📦 Theo dõi và cập nhật đơn hàng
- 📧 Gửi email xác nhận đơn hàng
- 🚚 Quản lý vận chuyển

---

## 💻 Yêu cầu hệ thống

### Phần cứng tối thiểu:
- RAM: 512MB (khuyến nghị 1GB+)
- Dung lượng ổ cứng: 500MB

### Phần mềm:
| Yêu cầu | Phiên bản | Ghi chú |
|---------|----------|--------|
| **PHP** | ≥ 8.3 | Bắt buộc |
| **Composer** | ≥ 2.0 | Quản lý thư viện PHP |
| **Node.js** | ≥ 16.0 | Để chạy Vite |
| **NPM** | ≥ 8.0 | Quản lý gói JavaScript |
| **Database** | MySQL 5.7+ hoặc SQLite | Lưu trữ dữ liệu |
| **Git** | ≥ 2.0 | Kiểm soát phiên bản |

### Trình duyệt hỗ trợ:
- Chrome/Chromium 90+
- Firefox 88+
- Safari 14+
- Edge 90+

---

## 🚀 Cài đặt

### Cách 1: Cài đặt tự động (Recommended)

```bash
# Bước 1: Clone hoặc tải dự án
cd c:\laragon\www\QlyThuVien

# Bước 2: Chạy lệnh setup tự động
composer run setup
```

Lệnh này sẽ tự động:
- Cài đặt các gói PHP (Composer)
- Tạo file `.env` từ `.env.example`
- Sinh khóa ứng dụng
- Chạy migrations (tạo bảng database)
- Cài đặt các gói Node.js
- Build asset Vite

### Cách 2: Cài đặt thủ công

```bash
# 1. Cài đặt các thư viện PHP
composer install

# 2. Tạo file environment
copy .env.example .env

# 3. Sinh khóa ứng dụng
php artisan key:generate

# 4. Cấu hình database trong .env
# DB_DATABASE=qly_thu_vien
# DB_USERNAME=root
# DB_PASSWORD=

# 5. Chạy migrations để tạo bảng
php artisan migrate

# 6. Cài đặt các gói Node.js
npm install

# 7. Build asset frontend
npm run build
```

### Cách 3: Chạy ứng dụng

#### Chạy ở chế độ development:
```bash
composer run dev
```

Lệnh này khởi động:
- 🖥️ **Laravel Server** (http://localhost:8000)
- 📦 **Job Queue** (xử lý email nền)
- 📋 **Logs** (xem log thời gian thực)
- ⚡ **Vite Dev Server** (hot reload CSS/JS)

#### Hoặc chạy từng phần riêng lẻ:
```bash
# Terminal 1: Chạy server Laravel
php artisan serve

# Terminal 2: Lắng nghe queue (email)
php artisan queue:listen

# Terminal 3: Xem logs
php artisan pail

# Terminal 4: Chạy Vite
npm run dev
```

---

## 📁 Cấu trúc dự án

```
QlyThuVien/
├── app/
│   ├── Models/
│   │   ├── User.php              # Model người dùng
│   │   ├── Book.php              # Model sách
│   │   ├── Category.php          # Model danh mục
│   │   ├── Order.php             # Model đơn hàng
│   │   ├── Cart.php              # Model giỏ hàng
│   │   └── Comment.php           # Model bình luận
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── BookController.php        # Quản lý sách
│   │   │   ├── CartController.php        # Quản lý giỏ hàng
│   │   │   ├── AuthController.php        # Xác thực người dùng
│   │   │   ├── ChatbotController.php     # Chatbot AI
│   │   │   └── CommentController.php     # Bình luận sách
│   │   ├── Admin/                        # Module quản trị
│   │   │   ├── BookController.php
│   │   │   ├── CategoryController.php
│   │   │   ├── UserController.php
│   │   │   └── DashboardController.php
│   │   └── Middleware/           # Middleware xác thực
│   └── Mail/
│       ├── WelcomeMail.php           # Email chào mừng
│       ├── OrderConfirmedMail.php    # Xác nhận đơn hàng
│       ├── ShippingNotificationMail.php  # Thông báo giao hàng
│       ├── OtpMail.php               # Email mã OTP
│       └── ContactMessage.php        # Email liên hệ
├── config/              # Cấu hình ứng dụng
├── database/
│   ├── migrations/      # Schema database
│   └── seeders/         # Dữ liệu mẫu
├── resources/
│   ├── css/            # CSS
│   ├── js/             # JavaScript
│   └── views/          # Blade templates
├── routes/
│   ├── web.php         # Web routes
│   └── console.php     # Console routes
├── storage/            # File upload, logs
├── tests/              # Unit & Feature tests
├── public/             # Public assets
├── vendor/             # Thư viện PHP (auto-generated)
├── node_modules/       # Thư viện Node (auto-generated)
├── .env                # Cấu hình môi trường
├── composer.json       # Phụ thuộc PHP
├── package.json        # Phụ thuộc Node
└── vite.config.js      # Cấu hình Vite
```

---

## 🔗 Các Model và Quan hệ

### User (Người dùng)
```php
- id: int (Primary Key)
- name: string
- email: string (unique)
- password: string
- is_admin: boolean (mặc định: false)
- created_at, updated_at: timestamp
- Quan hệ: 1 User có nhiều Orders, nhiều Carts
```

### Book (Sách)
```php
- id: int (Primary Key)
- title: string
- author: string
- publisher: string
- published_year: year
- category_id: foreign key (liên kết Category)
- quantity: int
- available: int
- description: text
- cover_image: string (URL hoặc đường dẫn file)
- status: enum (available, unavailable)
- code: string (mã sách)
- price: integer (lưu ở dạng nghìn)
- created_at, updated_at: timestamp
- Quan hệ: 1 Book thuộc 1 Category, có nhiều Comments
```

### Category (Danh mục)
```php
- id: int (Primary Key)
- name: string
- description: text
- created_at, updated_at: timestamp
- Quan hệ: 1 Category có nhiều Books
```

### Order (Đơn hàng)
```php
- id: int (Primary Key)
- user_id: foreign key
- order_number: string (unique, 6 chữ số)
- items: json (danh sách sách đã mua)
- total: float (tổng tiền)
- status: enum (pending, confirmed, shipped, completed)
- payment_method: string
- customer_name: string
- customer_email: string
- phone: string
- address: text
- is_shipped: boolean
- confirmed_at, shipped_at, completed_at: timestamp
- created_at, updated_at: timestamp
```

### Cart (Giỏ hàng)
```php
- id: int (Primary Key)
- user_id: foreign key
- book_id: foreign key
- quantity: int
- created_at, updated_at: timestamp
```

### Comment (Bình luận)
```php
- id: int (Primary Key)
- user_id: foreign key
- book_id: foreign key
- content: text
- rating: integer (1-5)
- created_at, updated_at: timestamp
```

---

## 📖 Hướng dẫn sử dụng

### Cho Khách hàng

#### 1. Đăng ký tài khoản
```
GET /register → Hiển thị form đăng ký
POST /register → Xử lý đăng ký (gửi email xác nhận)
```

#### 2. Đăng nhập
```
GET /login → Hiển thị form đăng nhập
POST /login → Xử lý đăng nhập (tạo session)
```

#### 3. Duyệt sách
```
GET / → Trang chủ - danh sách tất cả sách
GET /book/{id} → Xem chi tiết sách
GET /api/search-suggestions → Tìm kiếm gợi ý (Autocomplete)
```

#### 4. Giỏ hàng
```
Thêm vào giỏ → Lưu vào database
Xem giỏ hàng → Hiển thị danh sách sách
Thanh toán → Tạo đơn hàng
```

#### 5. Quên mật khẩu
```
GET /forgot-password → Nhập email
POST /forgot-password → Gửi OTP về email
GET /verify-otp → Nhập OTP
POST /verify-otp → Xác thực OTP
GET /reset-password → Nhập mật khẩu mới
POST /reset-password → Cập nhật mật khẩu
```

### Cho Quản trị viên

#### 1. Vào quản trị
```
- Đăng nhập với tài khoản admin (is_admin = true)
- Truy cập: /admin/dashboard
```

#### 2. Quản lý sách
```
GET /admin/books → Danh sách sách
POST /admin/books → Thêm sách mới
GET /admin/books/{id}/edit → Form chỉnh sửa
PUT /admin/books/{id} → Cập nhật sách
DELETE /admin/books/{id} → Xóa sách
```

#### 3. Quản lý danh mục
```
GET /admin/categories → Danh sách danh mục
POST /admin/categories → Thêm danh mục
PUT /admin/categories/{id} → Cập nhật danh mục
DELETE /admin/categories/{id} → Xóa danh mục
```

#### 4. Quản lý đơn hàng
```
GET /admin/orders → Danh sách đơn hàng
GET /admin/orders/{id} → Chi tiết đơn hàng
PATCH /admin/orders/{id}/confirm → Xác nhận đơn
PATCH /admin/orders/{id}/ship → Đánh dấu đã gửi
```

---

## 🔌 API Endpoints

### Sách
| Method | Endpoint | Mô tả |
|--------|----------|-------|
| GET | `/` | Danh sách sách trang chủ |
| GET | `/book/{id}` | Chi tiết sách |
| GET | `/api/search-suggestions` | Gợi ý tìm kiếm |

### Xác thực
| Method | Endpoint | Mô tả |
|--------|----------|-------|
| POST | `/register` | Đăng ký |
| POST | `/login` | Đăng nhập |
| POST | `/logout` | Đăng xuất |
| POST | `/forgot-password` | Gửi OTP |
| POST | `/verify-otp` | Xác nhận OTP |
| POST | `/reset-password` | Đổi mật khẩu |

### Giỏ hàng
| Method | Endpoint | Mô tả |
|--------|----------|-------|
| GET | `/cart` | Xem giỏ hàng |
| POST | `/cart/add` | Thêm vào giỏ |
| DELETE | `/cart/{id}` | Xóa khỏi giỏ |
| POST | `/cart/checkout` | Thanh toán |

### Chatbot AI
| Method | Endpoint | Mô tả |
|--------|----------|-------|
| POST | `/api/chatbot/message` | Gửi tin nhắn tới chatbot |
| GET | `/api/chatbot/recommendations` | Gợi ý sách |
| GET | `/api/chatbot/search` | Tìm kiếm sách |

### Quản trị
| Method | Endpoint | Mô tả |
|--------|----------|-------|
| GET | `/admin/dashboard` | Bảng điều khiển |
| GET | `/admin/books` | Quản lý sách |
| POST | `/admin/books` | Thêm sách |
| PUT | `/admin/books/{id}` | Sửa sách |
| DELETE | `/admin/books/{id}` | Xóa sách |

---

## 🤖 Tính năng Chatbot AI

Ứng dụng được trang bị một **Chatbot AI thông minh** giúp gợi ý sách dựa trên:

### Chức năng:
- 💬 Chat tương tác: Người dùng có thể trò chuyện và hỏi đáp
- 📚 Gợi ý sách: AI gợi ý sách phù hợp với sở thích
- 🔍 Tìm kiếm: Tìm sách theo thể loại, tác giả, năm xuất bản
- ⭐ Xếp hạng: Hiển thị sách được yêu thích nhất

### API Chatbot:
```bash
# Gửi tin nhắn đến chatbot
POST /api/chatbot/message
{
  "user_id": 1,
  "message": "Bạn có sách gì về lập trình không?"
}

# Lấy gợi ý sách
GET /api/chatbot/recommendations?user_id=1

# Tìm kiếm sách qua chatbot
GET /api/chatbot/search?query=lập+trình
```

---

## 📧 Hệ thống Email

Ứng dụng tự động gửi email trong các trường hợp:

### 1. Email Chào Mừng
- **Khi:** Người dùng đăng ký tài khoản
- **File:** `app/Mail/WelcomeMail.php`
- **Nội dung:** Cảm ơn đăng ký, hướng dẫn sử dụng

### 2. Email Xác Nhận Đơn Hàng
- **Khi:** Người dùng đặt hàng
- **File:** `app/Mail/OrderConfirmedMail.php`
- **Nội dung:** Chi tiết đơn hàng, mã đơn hàng

### 3. Email Thông Báo Vận Chuyển
- **Khi:** Admin đánh dấu đã gửi
- **File:** `app/Mail/ShippingNotificationMail.php`
- **Nội dung:** Thông tin giao hàng, mã vận chuyển

### 4. Email Mã OTP
- **Khi:** Người dùng quên mật khẩu
- **File:** `app/Mail/OtpMail.php`
- **Nội dung:** Mã OTP 6 chữ số

### 5. Email Liên Hệ
- **Khi:** Khách hàng gửi tin nhắn liên hệ
- **File:** `app/Mail/ContactMessage.php`
- **Nội dung:** Xác nhận nhận tin nhắn

### Cấu hình Email (.env):
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@qlythuvi.com
MAIL_FROM_NAME="QlyThuVien"
```

### Chạy Queue để gửi email:
```bash
php artisan queue:listen
```

---

## 🛡️ Hệ thống Quản trị

### Quyền truy cập

| Tính năng | Khách hàng | Quản trị | Ghi chú |
|-----------|-----------|---------|--------|
| Xem sách | ✅ | ✅ | - |
| Mua sách | ✅ | ✅ | - |
| Thêm sách | ❌ | ✅ | Chỉ admin |
| Quản lý danh mục | ❌ | ✅ | Chỉ admin |
| Xem tất cả đơn hàng | ❌ | ✅ | Chỉ admin |
| Xem bảng điều khiển | ❌ | ✅ | Chỉ admin |

### Middleware Bảo vệ:
```php
// Kiểm tra admin
Route::middleware('admin')->group(function () {
    // Chỉ admin có thể vào
});

// Kiểm tra đã login
Route::middleware('auth')->group(function () {
    // Chỉ user đã login có thể vào
});
```

---

## 🧪 Testing

### Chạy Unit Tests:
```bash
composer run test
```

### Chạy Feature Tests:
```bash
php artisan test --filter=FeatureName
```

### Các test file:
- `tests/Feature/` - Test tính năng
- `tests/Unit/` - Test unit code

---

## 🐛 Debugging

### Xem Logs:
```bash
# Xem logs theo thời gian thực
php artisan pail

# Xem logs file
tail -f storage/logs/laravel.log
```

### Database Debug:
```bash
php artisan tinker
# Sau đó có thể chạy lệnh Laravel:
# User::all();
# Book::find(1);
# Order::latest()->first();
```

### Inspect Database:
```bash
# Vào MySQL
mysql -u root qlythuvi

# Xem các bảng
SHOW TABLES;

# Xem cấu trúc bảng
DESCRIBE books;
```

---

## 📝 File Cấu hình Quan trọng

### `.env`
Cấu hình môi trường:
```env
APP_NAME=QlyThuVien
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=qlythuvi
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
...
```

### `config/app.php`
Cấu hình ứng dụng chính

### `config/database.php`
Cấu hình kết nối database

### `config/mail.php`
Cấu hình email

### `routes/web.php`
Định nghĩa tất cả routes

---

## 📦 Dependencies

### PHP Packages (Composer):
```json
{
  "laravel/framework": "^13.0",
  "laravel/tinker": "^3.0"
}
```

### JavaScript Packages (NPM):
```json
{
  "tailwindcss": "^4.0.0",
  "vite": "^8.0.0",
  "axios": "^1.14.0"
}
```

### Dev Dependencies:
- PHPUnit 12.5.12 - Unit Testing
- Faker - Dữ liệu test giả
- Mockery - Mock objects
- Tailwind CSS - Styling

---

## 🚀 Deploy (Triển khai)

### Deploy lên Server:
```bash
# 1. SSH vào server
ssh user@your-server.com

# 2. Clone repo
git clone https://github.com/yourname/qlythuvi.git

# 3. Cài đặt
cd qlythuvi
composer install --optimize-autoloader --no-dev
npm install --production
npm run build

# 4. Cấu hình
cp .env.example .env
php artisan key:generate
php artisan migrate --force

# 5. Cấu hình web server (Nginx/Apache)
# Trỏ document root đến /public

# 6. Cấu hình queue (optional)
php artisan queue:listen
```

### Cấu hình Nginx:
```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /var/www/qlythuvi/public;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        fastcgi_pass 127.0.0.1:9000;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

---

## 🤝 Đóng góp

Chúng tôi chào đón mọi đóng góp! Để đóng góp:

1. Fork dự án
2. Tạo branch tính năng (`git checkout -b feature/amazing-feature`)
3. Commit thay đổi (`git commit -m 'Add amazing feature'`)
4. Push lên branch (`git push origin feature/amazing-feature`)
5. Mở Pull Request

### Hướng dẫn Code:
- Tuân thủ PSR-12 coding standard
- Viết test cho tính năng mới
- Cập nhật README nếu cần
- Viết commit message rõ ràng

---

## 📞 Hỗ trợ

Có vấn đề? Liên hệ:
- 📧 Email: support@qlythuvi.com
- 💬 Discord: [QlyThuVien Community](https://discord.gg/qlythuvi)
- 🐛 Issues: [GitHub Issues](https://github.com/yourname/qlythuvi/issues)

---

## 📜 Giấy phép

Dự án này được cấp phép theo **MIT License**. Xem file [LICENSE](LICENSE) để chi tiết.

**Laravel** cũng được cấp phép dưới MIT License - xem [Laravel License](https://opensource.org/licenses/MIT).

---

## 📈 Roadmap (Kế hoạch phát triển)

- [ ] Thêm hệ thống review/rating sách
- [ ] Tích hợp thanh toán online (Stripe, VNPay)
- [ ] Hệ thống khuyến mãi/voucher
- [ ] Wishlist/Yêu thích
- [ ] Mobile app
- [ ] Tìm kiếm nâng cao với Elasticsearch
- [ ] Hệ thống giới thiệu bạn bè
- [ ] Live chat support

---

## 📅 Changelog

### v1.0.0 (2026-05-16)
- ✨ Tính năng cơ bản: duyệt sách, giỏ hàng
- 🔐 Xác thực người dùng
- 📧 Hệ thống email
- 🤖 Chatbot AI
- 🛠️ Dashboard quản trị
- 📱 Responsive design

---

## 👨‍💻 Tác giả

Phát triển bởi **QlyThuVien Team**

---

## 🙏 Cảm ơn

Cảm ơn tất cả những người đã đóng góp cho dự án này!

---

**Phiên bản:** 1.0.0  
**Cập nhật lần cuối:** 16/05/2026  
**Trạng thái:** 🟢 Active


