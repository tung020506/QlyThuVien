# 🐛 Debug Chatbot

## Bước 1: Mở Developer Tools
1. Mở trang: `http://localhost:8000/`
2. Nhấn **F12** để mở DevTools
3. Chọn tab **Console**

## Bước 2: Kiểm tra logs
Bạn sẽ thấy các log:
- ✅ `Chatbot script loaded` - Script đã load
- ✅ `Chat initialized` - Chat đã khởi tạo
- 🔘 `Toggle button clicked` - Khi click nút

## Bước 3: Test nút mở
1. Click nút chatbot (góc phải) 
2. Xem Console có log `🔘 Toggle button clicked` không
3. Xem chat window mở lên không

## Nếu không thấy logs:

### 1. Kiểm tra script load
```javascript
// Dán vào Console
document.getElementById('chat-toggle-btn')
```
Nếu null → HTML không load
Nếu `<button>...` → HTML load OK

### 2. Kiểm tra click event
```javascript
// Dán vào Console
document.getElementById('chat-toggle-btn').addEventListener('click', () => {
    console.log('CLICK DETECTED!');
});
```

### 3. Kiểm tra API
```javascript
// Dán vào Console
fetch('/api/chatbot/message', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
    },
    body: JSON.stringify({ message: 'Test' })
}).then(r => r.json()).then(d => console.log(d));
```

## Nếu vẫn không được

Kiểm tra:
1. `.env` có GEMINI_API_KEY không?
2. Database có bảng `books` không?
3. Server Laravel chạy chưa?

```bash
# Terminal 1
cd c:\laragon\www\QlyThuVien
php artisan serve

# Terminal 2 (để xem logs)
tail -f storage/logs/laravel.log
```

## Thông báo lỗi

Nếu thấy lỗi gì, dán toàn bộ error message từ Console ở đây!
