# 📚 Hướng dẫn tích hợp Chatbot AI gợi ý sách

## ✅ Các files đã được tạo

### 1. **Controller API** - `app/Http/Controllers/ChatbotController.php`
   - Xử lý tin nhắn từ Gemini AI
   - Gợi ý sách dựa trên câu hỏi
   - Tìm kiếm sách

### 2. **Routes API** - `routes/web.php` (đã thêm)
   ```
   POST   /api/chatbot/message         - Gửi tin nhắn
   GET    /api/chatbot/recommendations - Lấy sách gợi ý
   GET    /api/chatbot/search          - Tìm kiếm sách
   ```

### 3. **Frontend Component** - `resources/views/components/chatbot-widget.blade.php`
   - Chatbot UI (floating button)
   - Giao diện chat
   - Tích hợp JavaScript để gửi/nhận tin nhắn

### 4. **Layout chính** - `resources/views/layout.blade.php` (đã cập nhật)
   - Thêm chatbot widget vào cuối page

### 5. **Biến môi trường** - `.env` (đã cập nhật)
   ```
   GEMINI_API_KEY=AIzaSyAb7xLTPdl1DSFQmZZYKcpxvyFzYmLZ4uY
   GEMINI_MODEL=gemini-2.5-flash
   ```

## 🚀 Cách sử dụng

### Bước 1: Thêm chatbot vào các page cần thiết

Nếu bạn không dùng layout.blade.php chung, hãy thêm dòng này vào cuối body của mỗi view:

```blade
<!-- Chatbot Widget -->
@include('components.chatbot-widget')
```

### Bước 2: Đảm bảo Tailwind CSS được tải

Chatbot dùng Tailwind CSS, kiểm tra xem file `vite.config.js` có tích hợp Tailwind chưa:

```bash
npm run dev
```

Nếu không có Tailwind, thêm vào `package.json`:
```bash
npm install -D tailwindcss @tailwindcss/vite
```

### Bước 3: Kiểm tra CSRF token

File `layout.blade.php` đã có:
```blade
<meta name="csrf-token" content="{{ csrf_token() }}">
```

Đảm bảo tất cả view đều có meta tag này.

### Bước 4: Test API

Mở terminal và test:

```bash
# Test gợi ý
curl http://localhost:8000/api/chatbot/recommendations

# Test gửi tin nhắn
curl -X POST http://localhost:8000/api/chatbot/message \
  -H "Content-Type: application/json" \
  -d '{"message":"Gợi ý sách về lập trình"}'
```

## 🎯 Tính năng

✨ **Chatbot gợi ý sách thông minh:**
- 💬 Trò chuyện tự nhiên bằng tiếng Việt
- 📖 Gợi ý sách dựa trên nhu cầu khách hàng
- 🔍 Tìm kiếm sách theo tác giả, thể loại, mục đích
- 💰 Hiển thị giá sách
- ⏱️ Phản hồi nhanh từ Gemini AI
- 🎨 Giao diện đẹp, responsive

## ⚙️ Cấu hình

### Thay đổi API Key

Mở file `.env` và thay đổi:
```
GEMINI_API_KEY=YOUR_NEW_API_KEY
```

### Thay đổi model

Mở file `.env` và thay đổi:
```
GEMINI_MODEL=gemini-1.5-flash  # Hoặc model khác
```

### Tùy chỉnh prompt

Mở `app/Http/Controllers/ChatbotController.php` và chỉnh sửa hàm `createSystemPrompt()`.

## 🐛 Troubleshooting

### 1. Chatbot không hiển thị
- ✅ Kiểm tra xem layout.blade.php có include chatbot widget không
- ✅ Kiểm tra console browser (F12) có lỗi JavaScript không

### 2. Không kết nối được API
- ✅ Kiểm tra server Laravel có chạy không: `php artisan serve`
- ✅ Kiểm tra CSRF token có đúng không
- ✅ Kiểm tra GEMINI_API_KEY có đúng không

### 3. Gemini API trả về lỗi
- ✅ Kiểm tra API key còn quota không
- ✅ Kiểm tra kết nối mạng
- ✅ Xem logs: `tail -f storage/logs/laravel.log`

## 📝 Tùy chỉnh thêm

### Thay đổi màu sắc

Mở `resources/views/components/chatbot-widget.blade.php` và thay đổi:
- `from-blue-500 to-blue-600` → màu button
- `bg-blue-100` → màu tin nhắn bot
- `bg-blue-500` → màu tin nhắn user

### Thay đổi kích thước

Chỉnh sửa `w-96 h-[600px]` → kích thước chat window

## 🎉 Hoàn tất!

Bây giờ khách hàng có thể:
1. ✅ Nhấn nút chatbot ở góc phải
2. ✅ Gõ câu hỏi về sách
3. ✅ Nhận gợi ý từ AI
4. ✅ Tìm kiếm sách phù hợp
