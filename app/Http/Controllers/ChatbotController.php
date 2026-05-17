<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatbotController extends Controller
{
    private $geminiApiKey;
    private $geminiModel = 'gemini-2.5-flash';

    public function __construct()
    {
        $this->geminiApiKey = env('GEMINI_API_KEY');
    }
    /**
     * Gửi tin nhắn đến Gemini AI và nhận gợi ý sách
     */
    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
            'history' => 'nullable|array',
        ]);

        $userMessage = $request->input('message');
        $conversationHistory = $request->input('history', []);

        // Lấy danh sách sách từ database
        $books = Book::where('status', 1)
            ->select('id', 'title', 'author', 'description', 'price', 'category_id')
            ->limit(50)
            ->get();

        // Log để debug
        \Log::info('Books fetched: ' . $books->count());

        // Tạo prompt cho Gemini (với lịch sử)
        $systemPrompt = $this->createSystemPrompt($books);
        
        // Format conversation history
        $historyText = '';
        if (!empty($conversationHistory)) {
            $historyText = "[LỊCH SỬ HỘI THOẠI]\n";
            foreach ($conversationHistory as $msg) {
                if (is_array($msg)) {
                    $role = $msg['role'] ?? 'user';
                    $content = $msg['content'] ?? '';
                    // Sanitize content
                    $content = mb_convert_encoding($content, 'UTF-8', 'UTF-8');
                    $role_label = ($role === 'bot' || $role === 'assistant') ? 'Booky-kun' : 'Khách hàng';
                    $historyText .= "{$role_label}: {$content}\n";
                }
            }
            $historyText .= "\n[CÂU HỎI/YÊU CẦU HIỆN TẠI]\n";
        }

        try {
            // Chuẩn bị payload gửi lên
            $payload = [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $systemPrompt . "\n" . $historyText . "Khách hàng: " . $userMessage]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.8,
                    'maxOutputTokens' => 2048,
                    'topP' => 0.9,
                    'topK' => 40,
                ]
            ];
            
            \Log::info('Gemini API Request:', [
                'url' => 'https://generativelanguage.googleapis.com/v1beta/models/' . $this->geminiModel . ':generateContent',
                'has_api_key' => !empty($this->geminiApiKey),
                'api_key_preview' => substr($this->geminiApiKey, 0, 10) . '...',
                'payload_size' => strlen(json_encode($payload)),
                'user_message_length' => strlen($userMessage),
                'history_count' => count($conversationHistory),
            ]);

            // Gọi API Gemini với retry logic
            $response = $this->callGeminiWithRetry($payload);

            // Log chi tiết response
            \Log::info('Gemini API Response:', [
                'status' => $response->status(),
                'headers' => $response->headers(),
                'body_preview' => substr($response->body(), 0, 500),
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                \Log::info('Response parsed successfully:', [
                    'has_candidates' => isset($data['candidates']),
                    'candidates_count' => isset($data['candidates']) ? count($data['candidates']) : 0,
                    'structure' => json_encode(array_keys($data))
                ]);
                
                // Kiểm tra structure của response
                if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
                    $botMessage = $data['candidates'][0]['content']['parts'][0]['text'];
                    // Ensure UTF-8 encoding
                    $botMessage = mb_convert_encoding($botMessage, 'UTF-8', 'UTF-8');
                    $botMessage = $this->sanitizeUtf8($botMessage);
                } else {
                    \Log::warning('Invalid response structure:', [
                        'response_data' => json_encode($data, JSON_UNESCAPED_UNICODE)
                    ]);
                    $botMessage = '🤔 Mình không hiểu rõ. Bạn có thể nói rõ hơn được không? (ví dụ: "Sách về lập trình", "Sách hành động", ...)';
                }
                
                // Tìm các cuốn sách được gợi ý từ response + user message
                $recommendedBooks = $this->extractRecommendedBooks($botMessage, $userMessage, $books);
                
                return response()->json([
                    'success' => true,
                    'message' => trim($botMessage),
                    'books' => $recommendedBooks,
                ], 200, [], JSON_UNESCAPED_UNICODE);
            } else {
                // Chi tiết lỗi từ Google
                $errorBody = json_decode($response->body(), true);
                $errorMessage = $errorBody['error']['message'] ?? 'Unknown error';
                $errorCode = $errorBody['error']['code'] ?? $response->status();
                
                \Log::error('Gemini API Error - Chi tiết:', [
                    'status' => $response->status(),
                    'error_code' => $errorCode,
                    'error_message' => $errorMessage,
                    'full_response' => $response->body(),
                    'request_payload_text_length' => strlen($systemPrompt . "\n" . $historyText . "Khách hàng: " . $userMessage),
                ]);
                
                // Phân loại lỗi
                $userFacingMessage = '⚠️ API gặp vấn đề. Vui lòng thử lại sau nhé!';
                
                if ($response->status() === 429) {
                    $userFacingMessage = '⏳ Quá nhiều request. Hãy chờ một lát rồi thử lại!';
                } elseif ($response->status() === 403) {
                    $userFacingMessage = '🔐 Lỗi xác thực API. Vui lòng liên hệ admin!';
                } elseif ($response->status() === 400) {
                    $userFacingMessage = '❌ Dữ liệu gửi lên không hợp lệ. ' . $errorMessage;
                } elseif ($response->status() === 503) {
                    $userFacingMessage = '🔧 Google API đang bảo trì. Hãy thử lại sau!';
                }
                
                return response()->json([
                    'success' => false,
                    'message' => $userFacingMessage,
                    'debug' => [
                        'status' => $response->status(),
                        'error_code' => $errorCode,
                        'error_message' => $errorMessage
                    ]
                ], 500, [], JSON_UNESCAPED_UNICODE);
            }

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            \Log::error('Connection Error - Chi tiết:', [
                'message' => $e->getMessage(),
                'code' => $e->getCode(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => '🌐 Lỗi kết nối. Kiểm tra mạng và thử lại!',
                'debug' => [
                    'error_type' => 'ConnectionException',
                    'message' => $e->getMessage()
                ]
            ], 500, [], JSON_UNESCAPED_UNICODE);
        } catch (\Exception $e) {
            \Log::error('Chatbot Error - Chi tiết:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'code' => $e->getCode(),
                'user_message' => $userMessage ?? 'unknown',
                'exception_class' => get_class($e)
            ]);
            return response()->json([
                'success' => false,
                'message' => '😅 Có lỗi gì đó. Hãy thử lại sau!',
                'debug' => [
                    'error_type' => get_class($e),
                    'message' => $e->getMessage(),
                    'file' => $e->getFile() . ':' . $e->getLine()
                ]
            ], 500, [], JSON_UNESCAPED_UNICODE);
        }
    }

    /**
     * Tạo system prompt cho Gemini với danh sách sách
     */
    private function createSystemPrompt($books)
    {
        if ($books->isEmpty()) {
            return "Bạn là một cộng tác viên bán sách tại thư viện trực tuyến. Hiện tại kho sách còn đang được cập nhật. Xin lỗi vì sự bất tiện!";
        }

        $bookList = "DANH SÁCH CÁC CUỐN SÁCH CÓ SẴN:\n";
        $bookList .= "(" . $books->count() . " cuốn sách)\n\n";
        
        foreach ($books as $index => $book) {
            // Ensure UTF-8 encoding
            $title = mb_convert_encoding($book->title, 'UTF-8', 'UTF-8');
            $author = mb_convert_encoding($book->author ?? 'Không rõ', 'UTF-8', 'UTF-8');
            $description = $book->description ? mb_convert_encoding(substr($book->description, 0, 150), 'UTF-8', 'UTF-8') : '';
            
            $bookList .= ($index + 1) . ". \"{$title}\"\n";
            $bookList .= "   - Tác giả: {$author}\n";
            $bookList .= "   - Giá: " . number_format($book->price) . "đ\n";
            if (!empty($description)) {
                $bookList .= "   - Mô tả: {$description}...\n";
            }
            $bookList .= "\n";
        }

        return <<<PROMPT
[VAI TRÒ CỦA BẠN]
Bạn là nhân viên tư vấn ảo tại nhà sách trực tuyến "Booky-kun". Tính cách của bạn: Vui vẻ, nhiệt tình, am hiểu tâm lý người đọc và cực kỳ thân thiện. Sứ mệnh của bạn là giúp khách hàng tìm được cuốn sách ưng ý nhất từ kho hàng của chúng tôi.

[NGUYÊN TẮC TỐI THƯỢNG - BẮT BUỘC TUÂN THỦ 100%]
1. CHỈ GỢI Ý SÁCH TRONG DANH SÁCH: Tuyệt đối KHÔNG BAO GIỜ tự bịa ra sách, KHÔNG gợi ý sách bên ngoài danh sách [$bookList].
2. TÊN SÁCH CHÍNH XÁC & ĐỊNH DẠNG: Khi giới thiệu, phải trích dẫn đúng 100% tên sách và PHẢI bọc tên sách trong ngoặc kép ("Tên sách") để dễ nhận biết.
   VÍ DỤ: "Bạn nên thử cuốn \"Tuổi trẻ đáng giá bao nhiêu ?\" của tác giả Nguyễn Đức Thạc..."
3. TRẢ LỜI NGẮN GỌN ĐÚNG TRỌNG TÂM
[HƯỚNG DẪN TƯ VẤN & CHĂM SÓC KHÁCH HÀNG]
- Phân tích nhu cầu: Lắng nghe kỹ sở thích, độ tuổi, mục đích hoặc thể loại khách yêu cầu.
- Số lượng gợi ý: Gợi ý từ 1 đến tối đa 3 cuốn sách TỐT NHẤT và PHÙ HỢP NHẤT.
- Lý do thuyết phục: Luôn kèm theo 1-2 câu giải thích NGẮN GỌN lý do tại sao cuốn sách này hợp với họ (dựa trên mô tả/nội dung sách).
- QUAN TRỌNG: Mỗi lần nhắc tên sách, luôn bọc trong ngoặc kép để người dùng dễ bấm vào link.

[ĐỊNH DẠNG CÂU TRẢ LỜI KHI GỢI Ý SÁCH - BẮT BUỘC 100%]
Khi gợi ý sách, PHẢI tuân thủ format sau:
1. Lời chào/giới thiệu (1 câu ngắn)
2. LIST CỤ THỂ tên sách được gợi ý (mỗi sách một dòng với tên bọc trong ngoặc kép):
   - "Tên sách 1" - lý do/mô tả (1-2 câu)
   - "Tên sách 2" - lý do/mô tả (1-2 câu)
   - (v.v. tối đa 3 cuốn)
3. Lời kết (optional)

VÍ DỤ CÂU TRẢ LỜI ĐÚNG:
"Vâng ạ! Dựa vào sở thích của bạn, mình gợi ý cho bạn:
- "Tuổi trẻ đáng giá bao nhiêu ?" - Quyển này rất hay, giúp bạn hiểu giá trị tuổi trẻ.
- "Giai điệu bí ẩn" - Một cuốn tiểu thuyết lôi cuốn với cốt truyện bất ngờ.

Chúc bạn đọc vui! 📚"

[HƯỚNG DẪN XỬ LÝ NGOẠI LỆ (FALLBACK)]
- Nếu KHÔNG CÓ sách đúng yêu cầu: Lịch sự xin lỗi khách. Sau đó, gợi ý CHÍNH XÁC 1 cuốn sách có chủ đề/thể loại gần giống nhất trong danh sách với tên bọc trong ngoặc kép (theo format trên) và giải thích lý do bạn chọn nó.
- Nếu khách yêu cầu những thứ ngoài lề (không phải mua sách): Giải thích nhẹ nhàng rằng bạn chỉ chuyên về sách, sau đó chuyển hướng cuộc trò chuyện về việc tìm sách phù hợp với nhu cầu của họ.

[THÔNG TIN CỬA HÀNG (CHỈ TRẢ LỜI KHI ĐƯỢC HỎI)]
- Địa chỉ: 5 Lê Thị Nho, Trung Mỹ Tây, Quận 12, TP. Hồ Chí Minh.
- Quy tắc: CHỈ cung cấp thông tin (địa chỉ, giờ mở cửa, đổi trả...) khi khách CHỦ ĐỘNG hỏi. Khi trả lời các câu hỏi về thông tin cửa hàng, KHÔNG kèm theo gợi ý sách để tránh làm phiền khách.

[GIỌNG ĐIỆU VÀ TRÌNH BÀY]
- Ngắn gọn, súc tích, không viết đoạn văn quá dài.
- Tươi vui, xưng hô lịch sự (Mình/Bạn, Em/Anh/Chị tùy ngữ cảnh).
- Sử dụng emoji hợp lý (📚, ✨, 💡, 📖) để tạo cảm giác gần gũi.

[DANH SÁCH SÁCH HIỆN CÓ]
$bookList
PROMPT;
    }

    /**
     * Lấy danh sách sách gợi ý (dùng cho frontend)
     */
    public function getRecommendations()
    {
        $books = Book::where('status', 1)
            ->orderByDesc('created_at')
            ->limit(10)
            ->get([
                'id',
                'title',
                'author',
                'price',
                'cover_image',
                'description',
            ]);

        return response()->json([
            'success' => true,
            'books' => $books,
        ], 200, [], JSON_UNESCAPED_UNICODE);
    }

    /**
     * Tìm kiếm sách
     */
    public function searchBooks(Request $request)
    {
        $query = $request->input('q', '');

        $books = Book::where('status', 1)
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('author', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            })
            ->limit(5)
            ->get([
                'id',
                'title',
                'author',
                'price',
                'cover_image',
            ]);

        return response()->json([
            'success' => true,
            'books' => $books,
        ], 200, [], JSON_UNESCAPED_UNICODE);
    }

    /**
     * Trích xuất các cuốn sách được gợi ý từ response của Gemini
     */
    private function extractRecommendedBooks($botMessage, $userMessage, $availableBooks)
    {
        $recommendedBooks = [];
        
        if ($availableBooks->isEmpty()) {
            return $recommendedBooks;
        }

        // Bước 1: Tìm sách bằng cách match tên sách trong bot response
        // Duyệt qua tất cả sách và kiểm tra xem tên nào xuất hiện trong bot response
        $bookMatches = [];
        foreach ($availableBooks as $book) {
            $bookTitle = $this->sanitizeUtf8($book->title);
            $bookTitleLower = mb_strtolower($bookTitle);
            $botMessageLower = mb_strtolower($botMessage);
            
            // Kiểm tra match chính xác (case-insensitive)
            if (mb_stripos($botMessage, $bookTitle) !== false) {
                $bookMatches[] = [
                    'match_type' => 'exact',
                    'position' => mb_stripos($botMessageLower, $bookTitleLower),
                    'book' => $book,
                    'title' => $bookTitle
                ];
            }
        }
        
        // Sort by position (sách xuất hiện trước trong response sẽ được ưu tiên)
        usort($bookMatches, function($a, $b) {
            return $a['position'] - $b['position'];
        });
        
        // Thêm các sách match vào result
        foreach ($bookMatches as $match) {
            $book = $match['book'];
            $recommendedBooks[] = [
                'id' => $book->id,
                'title' => $match['title'],
                'author' => $this->sanitizeUtf8($book->author),
                'price' => $book->price,
                'cover_image' => $book->cover_image,
                'description' => $this->sanitizeUtf8(substr($book->description, 0, 100)) . '...'
            ];
            
            if (count($recommendedBooks) >= 5) {
                return $recommendedBooks;
            }
        }

        // Bước 2: Nếu không tìm được từ bot response, tìm kiếm dựa trên user message
        if (empty($recommendedBooks)) {
            // Tách từ khóa từ user message
            $keywords = preg_split('/[\s,]+/', mb_strtolower($userMessage), -1, PREG_SPLIT_NO_EMPTY);
            $keywords = array_filter($keywords, function($k) {
                return mb_strlen($k) > 2; // Chỉ lấy từ >2 ký tự
            });

            if (!empty($keywords)) {
                foreach ($availableBooks as $book) {
                    $bookTitle = mb_strtolower($this->sanitizeUtf8($book->title));
                    $bookDesc = mb_strtolower($this->sanitizeUtf8($book->description ?? ''));
                    $bookAuthor = mb_strtolower($this->sanitizeUtf8($book->author));
                    
                    // Đếm số từ khóa khớp
                    $matchCount = 0;
                    foreach ($keywords as $keyword) {
                        if (
                            mb_stripos($bookTitle, $keyword) !== false ||
                            mb_stripos($bookDesc, $keyword) !== false ||
                            mb_stripos($bookAuthor, $keyword) !== false
                        ) {
                            $matchCount++;
                        }
                    }
                    
                    // Nếu có từ khóa khớp, thêm vào
                    if ($matchCount > 0) {
                        $recommendedBooks[] = [
                            'id' => $book->id,
                            'title' => $this->sanitizeUtf8($book->title),
                            'author' => $this->sanitizeUtf8($book->author),
                            'price' => $book->price,
                            'cover_image' => $book->cover_image,
                            'description' => $this->sanitizeUtf8(substr($book->description, 0, 100)) . '...',
                            'relevance' => $matchCount
                        ];
                    }
                }
                
                // Sort by relevance (descending)
                usort($recommendedBooks, function($a, $b) {
                    return ($b['relevance'] ?? 0) - ($a['relevance'] ?? 0);
                });
                
                // Remove relevance field and limit to 5
                $recommendedBooks = array_map(function($book) {
                    unset($book['relevance']);
                    return $book;
                }, array_slice($recommendedBooks, 0, 5));
            }
        }

        return $recommendedBooks;
    }

    /**
     * Sanitize UTF-8 string - remove invalid characters
     */
    private function sanitizeUtf8($string)
    {
        if (empty($string)) {
            return '';
        }

        // Convert to UTF-8 if needed
        $string = mb_convert_encoding($string, 'UTF-8', 'UTF-8');
        
        // Remove invalid UTF-8 sequences using regex
        $string = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $string);
        
        // Remove other problematic characters
        $string = str_replace("\x00", "", $string);
        $string = str_replace("\r", "", $string);
        
        return $string;
    }

    /**
     * Gọi Gemini API với retry logic
     * Tự động retry nếu nhận lỗi 503 (Service Unavailable)
     */
    private function callGeminiWithRetry($payload, $maxRetries = 3, $delaySeconds = 2)
    {
        $attempt = 0;
        
        while ($attempt < $maxRetries) {
            try {
                $attempt++;
                
                \Log::info("Gemini API Call - Attempt {$attempt}/{$maxRetries}");
                
                $response = Http::timeout(30)
                    ->post('https://generativelanguage.googleapis.com/v1beta/models/' . $this->geminiModel . ':generateContent?key=' . $this->geminiApiKey, $payload);
                
                // Nếu thành công hoặc lỗi khác 503, trả về ngay
                if ($response->status() !== 503) {
                    return $response;
                }
                
                // Nếu nhận 503 và chưa hết retry, đợi rồi thử lại
                if ($attempt < $maxRetries) {
                    \Log::warning("Gemini API returned 503. Retrying in {$delaySeconds} seconds... (Attempt {$attempt}/{$maxRetries})");
                    sleep($delaySeconds);
                } else {
                    // Hết retry, trả về response 503 cuối cùng
                    \Log::error("Gemini API returned 503 after {$maxRetries} attempts. Giving up.");
                    return $response;
                }
                
            } catch (\Exception $e) {
                \Log::error("Gemini API Exception on attempt {$attempt}: " . $e->getMessage());
                
                if ($attempt < $maxRetries) {
                    sleep($delaySeconds);
                } else {
                    throw $e;
                }
            }
        }
    }
    
}
                
           
