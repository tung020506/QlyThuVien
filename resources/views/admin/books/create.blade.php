@extends('layouts.admin')

@section('title', 'Thêm Sách Mới')

@section('content')
<div class="page-header">
    <div>
        <h1>Thêm Sách Mới</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.books.index') }}">Quản Lý Sách</a></li>
                <li class="breadcrumb-item active">Thêm Mới</li>
            </ol>
        </nav>
    </div>
</div>

<div class="admin-card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.books.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="row">
                {{-- Mã sách --}}
                <div class="col-md-6 mb-4">
                    <label class="form-label" for="code"><i class="fas fa-barcode me-2"></i>Mã Sách <span class="text-danger">*</span></label>
                    <input type="text" id="code" name="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code') }}" required placeholder="VD: BOOK001">
                    @error('code')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tiêu đề --}}
                <div class="col-md-6 mb-4">
                    <label class="form-label" for="title"><i class="fas fa-heading me-2"></i>Tiêu Đề <span class="text-danger">*</span></label>
                    <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" required placeholder="Nhập tiêu đề sách">
                    @error('title')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                {{-- Tác giả --}}
                <div class="col-md-6 mb-4">
                    <label class="form-label" for="author"><i class="fas fa-user-pen me-2"></i>Tác Giả</label>
                    <input type="text" id="author" name="author" class="form-control @error('author') is-invalid @enderror" value="{{ old('author') }}" placeholder="Nhập tên tác giả">
                    @error('author')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Danh mục --}}
                <div class="col-md-6 mb-4">
                    <label class="form-label" for="category_id"><i class="fas fa-tag me-2"></i>Danh Mục <span class="text-danger">*</span></label>
                    <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                        <option value="">-- Chọn danh mục --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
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
                {{-- Số lượng --}}
                <div class="col-md-3 mb-4">
                    <label class="form-label" for="quantity"><i class="fas fa-cubes me-2"></i>Số Lượng</label>
                    <input type="number" id="quantity" name="quantity" class="form-control @error('quantity') is-invalid @enderror" value="{{ old('quantity', 0) }}" min="0">
                    @error('quantity')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Số lượng có sẵn --}}
                <div class="col-md-3 mb-4">
                    <label class="form-label" for="available"><i class="fas fa-check-circle me-2"></i>Số Lượng Có Sẵn</label>
                    <input type="number" id="available" name="available" class="form-control @error('available') is-invalid @enderror" value="{{ old('available', 0) }}" min="0">
                    @error('available')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Giá bán --}}
                <div class="col-md-3 mb-4">
                    <label class="form-label" for="price"><i class="fas fa-money-bill-wave me-2"></i>Giá Bán</label>
                    <input type="number" id="price" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', 0) }}" min="0" step="0.01">
                    @error('price')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Trạng thái --}}
                <div class="col-md-3 mb-4">
                    <label class="form-label"><i class="fas fa-toggle-on me-2"></i>Trạng Thái</label>
                    <div class="form-check form-switch pt-2">
                        <input name="status" type="hidden" value="0">
                        <input type="checkbox" class="form-check-input" id="status" name="status" value="1" {{ old('status') ? 'checked' : '' }}>
                        <label class="form-check-label" for="status">Kích hoạt</label>
                    </div>
                </div>
            </div>

            {{-- Mô tả chi tiết --}}
            <div class="mb-4">
                <label class="form-label" for="description"><i class="fas fa-book-open me-2"></i>Mô Tả Chi Tiết</label>
                <textarea id="description" name="description" class="form-control @error('description') is-invalid @enderror" rows="4" placeholder="Nhập mô tả chi tiết về sách...">{{ old('description') }}</textarea>
                @error('description')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            {{-- Ảnh bìa sách --}}
            <div class="mb-4">
                <label class="form-label" for="cover_image"><i class="fas fa-image me-2"></i>Ảnh Bìa</label>
                <input type="file" id="cover_image" name="cover_image" accept="image/*" class="form-control @error('cover_image') is-invalid @enderror">
                <small class="text-muted d-block mt-2">Định dạng: JPG, PNG, GIF (Tối đa 2MB)</small>
                @error('cover_image')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            {{-- Nút hành động --}}
            <div class="d-flex gap-3 pt-3 border-top">
                <button type="submit" class="btn btn-admin-primary">
                    <i class="fas fa-save me-2"></i>Lưu Sách
                </button>
                <a href="{{ route('admin.books.index') }}" class="btn btn-admin-secondary">
                    <i class="fas fa-times me-2"></i>Hủy
                </a>
            </div>
        </form>
    </div>
</div>
    <script>
    document.addEventListener('keydown', function(e) {
        if (e.key !== 'Enter') return;
        var t = e.target;
        if (!t) return;
        var tag = t.tagName ? t.tagName.toLowerCase() : '';
        var type = t.type ? t.type.toLowerCase() : '';
        if (tag === 'textarea') return; // allow newline in textareas
        if (type === 'file') return; // ignore file inputs
        var form = t.closest('form');
        if (form) {
            e.preventDefault();
            var submit = form.querySelector('button[type="submit"]');
            if (submit) submit.click();
            else form.submit();
        }
    });
    </script>
    @endsection
