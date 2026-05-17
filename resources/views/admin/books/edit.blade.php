@extends('layouts.admin')

@section('title', 'Chỉnh Sửa Sách')

@section('content')
<div class="page-header">
    <div>
        <h1>Chỉnh Sửa Sách</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.books.index') }}">Quản Lý Sách</a></li>
                <li class="breadcrumb-item active">{{ $book->title }}</li>
            </ol>
        </nav>
    </div>
</div>

<div class="admin-card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.books.update', $book->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                {{-- Tiêu đề --}}
                <div class="col-md-6 mb-4">
                    <label class="form-label" for="title"><i class="fas fa-heading me-2"></i>Tiêu Đề <span class="text-danger">*</span></label>
                    <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $book->title) }}" required placeholder="Nhập tiêu đề sách">
                    @error('title')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Mã sách --}}
                <div class="col-md-6 mb-4">
                    <label class="form-label" for="code"><i class="fas fa-barcode me-2"></i>Mã Sách <span class="text-danger">*</span></label>
                    <input type="text" id="code" name="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code', $book->code) }}" required placeholder="VD: BOOK001">
                    <small class="text-muted d-block mt-1">Phải duy nhất, không được trùng với sách khác</small>
                    @error('code')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                {{-- Tác giả --}}
                <div class="col-md-6 mb-4">
                    <label class="form-label" for="author"><i class="fas fa-user-pen me-2"></i>Tác Giả</label>
                    <input type="text" id="author" name="author" class="form-control @error('author') is-invalid @enderror" value="{{ old('author', $book->author) }}" placeholder="Nhập tên tác giả">
                    @error('author')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Danh mục --}}
                <div class="col-md-6 mb-4">
                    <label class="form-label" for="category_id"><i class="fas fa-tag me-2"></i>Danh Mục</label>
                    {{-- Category select: uses `category_id` foreign key. The option with
                        value="" keeps the field nullable (no category). When rendering
                        we compare `old('category_id', $book->category_id)` to mark
                        the correct option as selected. --}}
                    <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                        <option value="">-- Chọn danh mục --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                {{-- Số lượng tồn kho --}}
                <div class="col-md-3 mb-4">
                    <label class="form-label" for="quantity"><i class="fas fa-cubes me-2"></i>Số Lượng</label>
                    <input type="number" id="quantity" name="quantity" class="form-control @error('quantity') is-invalid @enderror" value="{{ old('quantity', $book->quantity) }}" min="0">
                    @error('quantity')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Số lượng có sẵn để bán --}}
                <div class="col-md-3 mb-4">
                    <label class="form-label" for="available"><i class="fas fa-check-circle me-2"></i>Số Lượng Có Sẵn</label>
                    <input type="number" id="available" name="available" class="form-control @error('available') is-invalid @enderror" value="{{ old('available', $book->available) }}" min="0">
                    <small class="text-muted d-block mt-1">Số sách có thể bán trong kho</small>
                    @error('available')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Giá bán --}}
                <div class="col-md-3 mb-4">
                    <label class="form-label" for="price"><i class="fas fa-money-bill-wave me-2"></i>Giá Bán</label>
                    <input type="number" id="price" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $book->price) }}" min="0" step="0.01">
                    @error('price')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Trạng thái --}}
                <div class="col-md-3 mb-4">
                    <label class="form-label"><i class="fas fa-toggle-on me-2"></i>Trạng Thái</label>
                    <div class="form-check form-switch pt-2">
                        <input name="status" type="hidden" value="0">
                        <input type="checkbox" class="form-check-input" id="status" name="status" value="1" {{ old('status', $book->status) ? 'checked' : '' }}>
                        <label class="form-check-label" for="status">Kích hoạt (hiển thị trên website)</label>
                    </div>
                </div>
            </div>

            {{-- Mô tả chi tiết sách --}}
            <div class="mb-4">
                <label class="form-label" for="description"><i class="fas fa-book-open me-2"></i>Mô Tả Chi Tiết</label>
                <textarea id="description" name="description" class="form-control @error('description') is-invalid @enderror" rows="4" placeholder="Nhập mô tả chi tiết về sách...">{{ old('description', $book->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            {{-- Ảnh bìa sách --}}
            <div class="mb-4">
                <label class="form-label"><i class="fas fa-image me-2"></i>Ảnh Bìa</label>
                
                {{-- Nếu đã có ảnh cũ thì hiển thị preview --}}
                @if($book->cover_image)
                    <div class="mb-3">
                        <div style="display: inline-block; border: 1px solid #ddd; border-radius: 5px; padding: 5px;">
                            <img src="{{ asset('images/' . $book->cover_image) }}" alt="cover" style="max-height:120px; border-radius: 3px;">
                        </div>
                        <p class="text-muted small mt-2">Ảnh bìa hiện tại</p>
                    </div>
                @endif

                {{-- Upload ảnh mới (optional) --}}
                <input type="file" id="cover_image" name="cover_image" accept="image/*" class="form-control @error('cover_image') is-invalid @enderror">
                <small class="text-muted d-block mt-2">Định dạng: JPG, PNG, GIF (Để trống nếu không muốn thay đổi)</small>
                @error('cover_image')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            {{-- Nút hành động --}}
            <div class="d-flex gap-3 pt-3 border-top">
                <button type="submit" class="btn btn-admin-primary">
                    <i class="fas fa-save me-2"></i>Lưu Thay Đổi
                </button>
                <a href="{{ route('admin.books.index') }}" class="btn btn-admin-secondary">
                    <i class="fas fa-times me-2"></i>Hủy
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Thông tin bổ sung --}}
<div class="admin-card mt-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Thông Tin Sách</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <p><strong>Mã Sách:</strong> <code style="background-color: #f0f4ff; padding: 0.25rem 0.5rem; border-radius: 3px;">{{ $book->code }}</code></p>
                <p><strong>ID:</strong> #{{ $book->id }}</p>
                <p><strong>Trạng Thái:</strong> 
                    @if($book->status)
                        <span class="badge-status badge-success">Kích Hoạt</span>
                    @else
                        <span class="badge-status badge-danger">Tắt</span>
                    @endif
                </p>
                        <p><strong>Giá Bán:</strong> 
                            @if($book->price || $book->price === 0)
                                <code style="background-color: #f0f4ff; padding: 0.25rem 0.5rem; border-radius: 3px;">{{ number_format($book->price, 2) }}</code>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </p>
            </div>
            <div class="col-md-6">
                <p><strong>Ngày Tạo:</strong> 
                    @if($book->created_at)
                        {{ $book->created_at->format('d/m/Y H:i') }}
                    @else
                        <span class="text-muted">—</span>
                    @endif
                </p>
                <p><strong>Lần Cập Nhật:</strong> 
                    @if($book->updated_at)
                        {{ $book->updated_at->format('d/m/Y H:i') }}
                    @else
                        <span class="text-muted">—</span>
                    @endif
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Submit form on Enter key but only when inside an admin form and not
// when focused on textarea or file inputs. Scoped to avoid accidental
// submissions from other pages.
document.addEventListener('keydown', function(e) {
    if (e.key !== 'Enter') return;
    var t = e.target;
    if (!t) return;
    var form = t.closest('form');
    if (!form) return; // only act when inside a form

    // Only for admin forms (safety): require an ancestor with class 'admin-content'
    if (!form.closest('.admin-content')) return;

    var tag = t.tagName ? t.tagName.toLowerCase() : '';
    var type = t.type ? t.type.toLowerCase() : '';
    if (tag === 'textarea') return; // allow newline in textareas
    if (type === 'file') return; // ignore file inputs

    e.preventDefault();
    var submit = form.querySelector('button[type="submit"]');
    if (submit) submit.click();
    else form.submit();
});
</script>
@endpush
