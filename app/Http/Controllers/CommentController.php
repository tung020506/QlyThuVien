<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Book;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Hiển thị form thêm bình luận
     */
    public function create($bookId)
    {
        $book = Book::findOrFail($bookId);
        return view('partials.comment-form', compact('book'));
    }

    /**
     * Lưu bình luận mới
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'rating' => 'required|integer|min:1|max:5',
            'content' => 'required|string|min:10|max:1000',
        ], [
            'rating.required' => 'Vui lòng đánh giá sao',
            'content.required' => 'Vui lòng nhập nội dung bình luận',
            'content.min' => 'Bình luận phải có ít nhất 10 ký tự',
            'content.max' => 'Bình luận không được vượt quá 1000 ký tự',
        ]);

        // Kiểm tra xem người dùng đã bình luận sách này chưa
        $existingComment = Comment::where('user_id', auth()->id())
            ->where('book_id', $validated['book_id'])
            ->first();

        if ($existingComment) {
            // Cập nhật bình luận cũ
            $existingComment->update([
                'rating' => $validated['rating'],
                'content' => $validated['content'],
            ]);
            return redirect()->back()->with('success', 'Cập nhật bình luận thành công!');
        }

        // Tạo bình luận mới
        Comment::create([
            'user_id' => auth()->id(),
            'book_id' => $validated['book_id'],
            'rating' => $validated['rating'],
            'content' => $validated['content'],
        ]);

        return redirect()->back()->with('success', 'Thêm bình luận thành công!');
    }

    /**
     * Cập nhật bình luận
     */
    public function update(Request $request, $id)
    {
        $comment = Comment::findOrFail($id);

        // Kiểm tra xem người dùng có quyền cập nhật hay không
        if ($comment->user_id != auth()->id()) {
            return redirect()->back()->with('error', 'Bạn không có quyền sửa bình luận này!');
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'content' => 'required|string|min:10|max:1000',
        ]);

        $comment->update($validated);

        return redirect()->back()->with('success', 'Cập nhật bình luận thành công!');
    }

    /**
     * Xóa bình luận
     */
    public function destroy($id)
    {
        $comment = Comment::findOrFail($id);

        // Kiểm tra xem người dùng có quyền xóa hay không
        if ($comment->user_id != auth()->id()) {
            return redirect()->back()->with('error', 'Bạn không có quyền xóa bình luận này!');
        }
$comment->delete();

        return redirect()->back()->with('success', 'Xóa bình luận thành công!');
    }

    /**
     * Hiển thị bình luận của người dùng trong dashboard
     */
    public function myComments()
    {
        $comments = auth()->user()->comments()->with('book')->paginate(5);
        return view('partials.my-comments', compact('comments'));
    }
}
