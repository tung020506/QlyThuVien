<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Hiển thị danh sách danh mục
     */
    public function index()
    {
        $categories = Category::latest()->paginate(20);
        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Hiển thị form tạo danh mục mới
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Lưu danh mục mới
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string|max:1000',
            'status' => 'nullable|boolean',
        ]);

        // Tạo slug từ tên danh mục
        $baseSlug = Str::slug($data['name']);
        $slug = $baseSlug;
        $i = 1;
        // Ensure slug is unique by appending a counter when necessary
        while (Category::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $i++;
        }
        $data['slug'] = $slug;
        $data['status'] = $data['status'] ?? true;

        try {
            Category::create($data);
            return redirect()->route('admin.categories.index')->with('success', 'Đã thêm danh mục');
        } catch (\Throwable $e) {
            \Log::error('Category store failed: ' . $e->getMessage());
            return redirect()->route('admin.categories.create')->withInput()->with('error', 'Có lỗi khi thêm danh mục. Vui lòng thử lại.');
        }
    }

    /**
     * Hiển thị form chỉnh sửa danh mục
     */
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Cập nhật danh mục
     */
    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string|max:1000',
            'status' => 'nullable|boolean',
        ]);

        // Cập nhật slug nếu tên thay đổi
        $baseSlug = Str::slug($data['name']);
        $slug = $baseSlug;
        $i = 1;
        // Ensure slug uniqueness excluding current category
        while (Category::where('slug', $slug)->where('id', '<>', $category->id)->exists()) {
            $slug = $baseSlug . '-' . $i++;
        }
        $data['slug'] = $slug;
        $data['status'] = $data['status'] ?? true;

        try {
            $category->update($data);
            return redirect()->route('admin.categories.index')->with('success', 'Đã cập nhật danh mục');
        } catch (\Throwable $e) {
            \Log::error('Category update failed: ' . $e->getMessage());
            return redirect()->route('admin.categories.edit', $category->id)->withInput()->with('error', 'Có lỗi khi cập nhật danh mục. Vui lòng thử lại.');
        }
    }

    /**
     * Xóa danh mục
     */
    public function destroy(Category $category)
    {
        // Kiểm tra xem danh mục có sách không
        // Prevent deleting a category that still has books. If you need to
        // remove categories, either reassign or migrate books first to avoid
        // creating orphan references that can break forms and UI.
        if ($category->books()->count() > 0) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'Không thể xóa danh mục vì còn sách trong danh mục này');
        }

        // Safe to delete when no related books exist.
        try {
            $category->delete();
            return redirect()->route('admin.categories.index')->with('success', 'Đã xóa danh mục');
        } catch (\Throwable $e) {
            \Log::error('Category delete failed: ' . $e->getMessage());
            return redirect()->route('admin.categories.index')->with('error', 'Có lỗi khi xóa danh mục.');
        }
    }
}
