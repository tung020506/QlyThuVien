@extends('layouts.admin')

@section('title', 'Chỉnh Sửa Danh Mục')

@section('content')
<div class="page-header">
    <div>
        <h1>Chỉnh Sửa Danh Mục</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.categories.index') }}">Quản Lý Danh Mục</a></li>
                <li class="breadcrumb-item active">{{ $category->name }}</li>
            </ol>
        </nav>
    </div>
</div>

<div class="admin-card">
    <div class="card-body">
        {{-- Use slug in route because Category model uses slug as route key name. --}}
        <form method="POST" action="{{ route('admin.categories.update', $category->slug) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="form-label" for="name"><i class="fas fa-tag me-2"></i>Tên Danh Mục <span class="text-danger">*</span></label>
                <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" 
                    value="{{ old('name', $category->name) }}" required placeholder="VD: Khoa học, Tâm lý...">
                @error('name')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label" for="description"><i class="fas fa-align-left me-2"></i>Mô Tả</label>
                <textarea id="description" name="description" class="form-control @error('description') is-invalid @enderror" 
                    rows="4" placeholder="Nhập mô tả danh mục...">{{ old('description', $category->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label"><i class="fas fa-toggle-on me-2"></i>Trạng Thái</label>
                <div class="form-check form-switch pt-2">
                    <input name="status" type="hidden" value="0">
                    <input type="checkbox" class="form-check-input" id="status" name="status" value="1" {{ old('status', $category->status) ? 'checked' : '' }}>
                    <label class="form-check-label" for="status">Kích hoạt danh mục</label>
                </div>
            </div>

            <div class="d-flex gap-3 pt-3 border-top">
                <button type="submit" class="btn btn-admin-primary">
                    <i class="fas fa-save me-2"></i>Lưu Thay Đổi
                </button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-admin-secondary">
                    <i class="fas fa-times me-2"></i>Hủy
                </a>
            </div>
        </form>
    </div>
</div>

<div class="admin-card mt-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Thông Tin Danh Mục</h5>
    </div>
    <div class="card-body">
        <p><strong>ID:</strong> #{{ $category->id }}</p>
        <p><strong>Slug:</strong> <code>{{ $category->slug }}</code></p>
        <p><strong>Số sách:</strong> <span class="badge bg-info">{{ $category->books()->count() }}</span></p>
        <p><strong>Ngày tạo:</strong> {{ $category->created_at->format('d/m/Y H:i') }}</p>
        <p><strong>Lần cập nhật:</strong> {{ $category->updated_at->format('d/m/Y H:i') }}</p>
    </div>
</div>
@endsection
