<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Category;

class BookController extends Controller
{
    /**
     * Hiển thị danh sách sách ở trang quản trị.
     * 
     * GET /admin/books
     * - Lấy sách mới nhất trước (latest)
     * - Phân trang 20 sách/trang
     * - Truyền biến $books sang view
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index()
    {
        // Eager-load `category` to avoid N+1 queries and to ensure the view
        // can safely access `$book->category` without extra queries.
        $books = Book::with('category')->latest()->paginate(20);
        return view('admin.books.index', compact('books'));
    }

    /**
     * Hiển thị form tạo sách mới.
     * 
     * GET /admin/books/create
     * - Trả về view form trống để thêm sách mới
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function create()
    {
        $categories = Category::where('status', true)->get();
        return view('admin.books.create', compact('categories'));
    }

    /**
     * Xử lý lưu sách mới vào cơ sở dữ liệu.
     * 
     * POST /admin/books
     * - Validate toàn bộ dữ liệu đầu vào
     * - Xử lý upload ảnh bìa (nếu có)
     * - Lưu record vào bảng books
     * - Redirect về danh sách với thông báo thành công
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validate dữ liệu từ form
        $data = $request->validate([
            'title' => 'required|string|max:255',                      // Tiêu đề: bắt buộc
            'code' => 'required|string|max:50|unique:books,code',      // Mã sách: bắt buộc + duy nhất
            'author' => 'nullable|string|max:255',                      // Tác giả: optional
            'category_id' => 'nullable|exists:categories,id',          // Danh mục: optional, phải tồn tại
            'price' => 'nullable|numeric|min:0',                        // Giá bán: optional, số
            'quantity' => 'nullable|integer',                           // Số lượng tồn: optional
            'available' => 'nullable|integer',                          // Số lượng có sẵn: optional
            'description' => 'nullable|string',                         // Mô tả: optional, không giới hạn
            'cover_image' => 'nullable|file|image|max:5120',           // Ảnh bìa: file ảnh tối đa 5MB
            'status' => 'nullable|boolean',                             // Trạng thái: optional (0 hoặc 1)
        ]);

        // Xử lý upload ảnh bìa vào thư mục public/images
        if ($request->hasFile('cover_image')) {
            $file = $request->file('cover_image');
            // Tạo tên file: timestamp_tenbanco (loại bỏ ký tự đặc biệt)
            $filename = time() . '_' . preg_replace('/[^A-Za-z0-9_.-]/', '_', $file->getClientOriginalName());
            // Di chuyển file vào public/images
            $file->move(public_path('images'), $filename);
            // Lưu tên file vào mảng data
            $data['cover_image'] = $filename;
        }

        // Tạo record sách mới (Model sử dụng $fillable để mass assign)
        Book::create($data);

        // Chuyển hướng về danh sách với thông báo thành công
        return redirect()->route('admin.books.index')->with('success', 'Đã thêm sách.');
    }

    /**
     * Hiển thị form chỉnh sửa sách.
     * 
     * GET /admin/books/{id}/edit
     * - Tìm sách theo ID
     * - Trả về form với dữ liệu sách hiện tại
     * - Nếu không tìm thấy: 404
     *
     * @param  int  $id - ID sách cần chỉnh sửa
     * @return \Illuminate\Contracts\View\View
     */
    public function edit($id)
    {
        // Tìm sách hoặc báo 404 nếu không tìm thấy
        $book = Book::findOrFail($id);
        $categories = Category::where('status', true)->get();
        return view('admin.books.edit', compact('book', 'categories'));
    }

    /**
     * Cập nhật thông tin sách.
     * 
     * PUT /admin/books/{id}
     * - Tìm sách theo ID
     * - Validate dữ liệu mới
     * - Xử lý upload ảnh mới (nếu có)
     * - Cập nhật record
     * - Redirect về danh sách với thông báo thành công
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id - ID sách cần cập nhật
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        // Tìm sách hoặc báo 404
        $book = Book::findOrFail($id);

        // Validate dữ liệu (code phải unique nhưng bỏ qua ID hiện tại)
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:books,code,' . $book->id,
            'author' => 'nullable|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'price' => 'nullable|numeric|min:0',
            'quantity' => 'nullable|integer',
            'available' => 'nullable|integer',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|file|image|max:5120',
            'status' => 'nullable|boolean',
        ]);

        // Xử lý upload ảnh mới (nếu được upload)
        // Nếu không upload, ảnh cũ vẫn giữ nguyên
        if ($request->hasFile('cover_image')) {
            $file = $request->file('cover_image');
            $filename = time() . '_' . preg_replace('/[^A-Za-z0-9_.-]/', '_', $file->getClientOriginalName());
            $file->move(public_path('images'), $filename);
            $data['cover_image'] = $filename;
        }

        // Cập nhật record (chỉ cập nhật fields trong $data)
        $book->update($data);

        // Chuyển hướng về danh sách với thông báo thành công
        return redirect()->route('admin.books.index')->with('success', 'Đã cập nhật sách.');
    }

    /**
     * Xóa sách khỏi cơ sở dữ liệu.
     * 
     * DELETE /admin/books/{id}
     * - Tìm sách theo ID
     * - Xóa record
     * - Redirect về danh sách với thông báo thành công
     * 
     * Lưu ý: Hiện tại không xóa ảnh từ public/images
     * (nên thêm logic xóa file nếu tồn tại)
     *
     * @param  int  $id - ID sách cần xóa
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        // Tìm sách hoặc báo 404
        $book = Book::findOrFail($id);
        
        // TODO: Nên thêm logic xóa ảnh từ public/images trước khi xóa record
        // if ($book->cover_image && file_exists(public_path('images/' . $book->cover_image))) {
        //     unlink(public_path('images/' . $book->cover_image));
        // }

        // Xóa record khỏi database
        $book->delete();

        // Chuyển hướng về danh sách với thông báo thành công
        return redirect()->route('admin.books.index')->with('success', 'Đã xóa sách.');
    }
}

