<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Category;

class BookController extends Controller
{
    /**
     * Hiển thị danh sách sách cho trang demo hoặc kết quả tìm kiếm.
     * Nếu có tham số `page` thì phân trang, nếu không chỉ lấy một số mẫu để demo.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Contracts\View\View
     */
    // tìm kiếm
    public function index(Request $request)
    {
        $query = Book::query()->with('category');

        // 🔍 Lọc theo danh mục nếu có
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // 🔍 Nếu có nhập keyword
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;

            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'LIKE', '%' . $keyword . '%')
                  ->orWhere('author', 'LIKE', '%' . $keyword . '%')
                  ->orWhere('code', 'LIKE', '%' . $keyword . '%');
            });
        }

        // Chỉ lấy sách có status = 1
        $query->where('status', 1);

        // Phân trang
        if ($request->query('page')) {
            $books = $query->paginate(8);
        } else {
            $books = $query->take(8)->get();
        }

        // Lấy danh mục để hiển thị filter
        $categories = Category::where('status', true)->get();

        return view('demo-books', compact('books', 'categories'));
    }
    /**
     * API tìm kiếm sách với gợi ý tự động (Autocomplete)
     * Trả về JSON với danh sách sách khớp từ khóa - cải thiện matching
     */
    public function searchSuggestions(Request $request)
    {
        $keyword = $request->input('q', '');
        
        if (strlen($keyword) < 1) {
            return response()->json([]);
        }

        // Normalize keyword: xóa dấu cách thừa, chuyển lowercase
        $keyword = trim($keyword);
        $keywordLower = strtolower($keyword);
        
        // Tách từ khóa thành từng từ để tìm linh hoạt hơn
        $keywords = explode(' ', $keywordLower);
        $keywords = array_filter($keywords); // Loại bỏ từ rỗng

        // Xây dựng query - ưu tiên kết quả chính xác nhất
        $query = Book::query()
            ->select('id', 'title', 'author', 'code', 'cover_image', 'price', 'available');

        // Nếu chỉ có 1 từ khóa, tìm kiếm tương đối chặt hơn
        if (count($keywords) === 1) {
            $kw = $keywords[0];
            $query->where(function ($q) use ($kw) {
                // Ưu tiên: bắt đầu bằng keyword (match nhất)
                $q->whereRaw("LOWER(title) LIKE ?", [$kw . '%'])
                  ->orWhereRaw("LOWER(author) LIKE ?", [$kw . '%'])
                  ->orWhereRaw("LOWER(code) LIKE ?", [$kw . '%'])
                  // Thứ hai: chứa keyword ở bất kỳ đâu
                  ->orWhereRaw("LOWER(title) LIKE ?", ['%' . $kw . '%'])
                  ->orWhereRaw("LOWER(author) LIKE ?", ['%' . $kw . '%'])
                  ->orWhereRaw("LOWER(code) LIKE ?", ['%' . $kw . '%']);
            });
        } else {
            // Nếu có nhiều từ, tìm sách chứa ít nhất 1 từ
            $query->where(function ($q) use ($keywords) {
                foreach ($keywords as $kw) {
                    $q->orWhereRaw("LOWER(title) LIKE ?", ['%' . $kw . '%'])
                      ->orWhereRaw("LOWER(author) LIKE ?", ['%' . $kw . '%'])
                      ->orWhereRaw("LOWER(code) LIKE ?", ['%' . $kw . '%']);
                }
            });
        }

        // Sắp xếp: ưu tiên kết quả match chính xác nhất
        // (Bắt đầu bằng keyword > chứa keyword)
        $books = $query->limit(10)->get();

        // Nếu kết quả < 5, thêm kết quả tương đối (dùng LIKE '%' ở cả 2 đầu)
        if ($books->count() < 5) {
            $additionalBooks = Book::where(function ($q) use ($keywords) {
                foreach ($keywords as $kw) {
                    $q->orWhereRaw("LOWER(title) LIKE ?", ['%' . $kw . '%'])
                      ->orWhereRaw("LOWER(author) LIKE ?", ['%' . $kw . '%'])
                      ->orWhereRaw("LOWER(category) LIKE ?", ['%' . $kw . '%']);
                }
            })
            ->select('id', 'title', 'author', 'code', 'cover_image', 'price', 'available')
            ->limit(10 - $books->count())
            ->get();
            
            $books = $books->merge($additionalBooks)->unique('id');
        }

        // Format output
        $suggestions = $books->map(function ($book) {
            return [
                'id' => $book->id,
                'title' => $book->title,
                'author' => $book->author,
                'code' => $book->code,
                'image' => $book->cover_image ? asset('images/' . $book->cover_image) : null,
                'price' => number_format($book->price, 0, ',', '.'),
                'available' => $book->available > 0,
                'url' => route('book.detail', $book->id)
            ];
        });

        return response()->json($suggestions->values());
    }

    /**
     * Hiển thị chi tiết một cuốn sách.
     *
     * @param  int  $id
     * @return \Illuminate\Contracts\View\View
     */
    // chi tiết
    public function show($id)
    {
    $book = Book::with('category', 'comments')->findOrFail($id);
    // Lấy tất cả bình luận của cuốn sách này (với user info)
    $comments = \App\Models\Comment::where('book_id', $id)
        ->with('user')
        ->latest()
        ->paginate(5);
    
    return view('book-detail', compact('book', 'comments'));
}
}
