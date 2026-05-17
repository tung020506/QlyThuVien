@extends('layouts.admin')

@section('title', 'Thêm Danh Mục')

@section('content')
<div class="page-header">
    <div>
        <h1>Thêm Danh Mục</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.categories.index') }}">Quản Lý Danh Mục</a></li>
                <li class="breadcrumb-item active">Thêm Mới</li>
            </ol>
        </nav>
    </div>
</div>

<div class="admin-card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.categories.store') }}">
            @csrf

            <div class="mb-4">
                <label class="form-label" for="name"><i class="fas fa-tag me-2"></i>Tên Danh Mục <span class="text-danger">*</span></label>
                <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" 
                    value="{{ old('name') }}" required placeholder="VD: Khoa học, Tâm lý...">
                @error('name')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label" for="description"><i class="fas fa-align-left me-2"></i>Mô Tả</label>
                <textarea id="description" name="description" class="form-control @error('description') is-invalid @enderror" 
                    rows="4" placeholder="Nhập mô tả danh mục...">{{ old('description') }}</textarea>
                @error('description')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label"><i class="fas fa-toggle-on me-2"></i>Trạng Thái</label>
                <div class="form-check form-switch pt-2">
                    <input name="status" type="hidden" value="0">
                    <input type="checkbox" class="form-check-input" id="status" name="status" value="1" {{ old('status', true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="status">Kích hoạt danh mục</label>
                </div>
            </div>

            <div class="d-flex gap-3 pt-3 border-top">
                <button type="submit" class="btn btn-admin-primary">
                    <i class="fas fa-save me-2"></i>Lưu Danh Mục
                </button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-admin-secondary">
                    <i class="fas fa-times me-2"></i>Hủy
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
