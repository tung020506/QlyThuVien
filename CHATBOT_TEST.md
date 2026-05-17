# Test Chatbot API

## 1. Test API Gợi ý sách
```bash
curl http://localhost:8000/api/chatbot/recommendations
```

## 2. Test API Gửi tin nhắn
```bash
curl -X POST http://localhost:8000/api/chatbot/message \
  -H "Content-Type: application/json" \
  -d '{"message":"Gợi ý sách phát triển bản thân cho tôi"}'
```

## 3. Test API Tìm kiếm
```bash
curl "http://localhost:8000/api/chatbot/search?q=lập%20trình"
```

## Cách test trực tiếp trên web

1. Mở trang: `http://localhost:8000/`
2. Nhấn nút chatbot (góc phải)
3. Click một trong các gợi ý nhanh, hoặc gõ câu hỏi
4. Xem phản hồi từ AI

## Nếu có lỗi

1. **Kiểm tra logs**: `tail -f storage/logs/laravel.log`
2. **Kiểm tra console trình duyệt**: F12 → Console
3. **Kiểm tra API Key**: Xem `.env` file
4. **Kiểm tra database**: Chắc chắn bảng `books` có dữ liệu

## Kích hoạt debug mode

Mở `.env` và thay đổi:
```
APP_DEBUG=true   # Hiển thị error details
```
