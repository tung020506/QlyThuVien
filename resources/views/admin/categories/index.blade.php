@extends('layouts.admin')

@section('title', 'Quản Lý Danh Mục')

@section('content')
<div class="page-header">
    <div>
        <h1>Quản Lý Danh Mục</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item active">Danh Mục Sách</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-admin-primary">
        <i class="fas fa-plus me-2"></i>Thêm Danh Mục
    </a>
</div>

@if ($message = Session::get('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ $message }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if ($message = Session::get('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="admin-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Tên Danh Mục</th>
                    <th>Slug</th>
                    <th>Số Sách</th>
                    <th>Trạng Thái</th>
                    <th>Ngày Tạo</th>
                    <th class="text-end">Hành Động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td><strong>#{{ $category->id }}</strong></td>
                        <td>{{ $category->name }}</td>
                        <td><code>{{ $category->slug }}</code></td>
                        <td>
                            <span class="badge badge-info">{{ $category->books()->count() }}</span>
                        </td>
                        <td>
                            @if($category->status)
                                <span class="badge bg-success">Kích Hoạt</span>
                            @else
                                <span class="badge bg-secondary">Tắt</span>
                            @endif
                        </td>
                        <td>{{ $category->created_at->format('d/m/Y H:i') }}</td>
                        <td class="text-end">
                            {{-- Use slug for route-model binding: Category->getRouteKeyName() returns 'slug' --}}
                            <a href="{{ route('admin.categories.edit', $category->slug) }}" class="btn btn-sm btn-warning" title="Chỉnh Sửa">
                                <i class="fas fa-edit"></i>
                            </a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category->slug) }}" style="display:inline;" class="category-delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Xóa" onclick="return confirm('Bạn chắc chắn muốn xóa?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="fas fa-inbox me-2"></i>Không có danh mục nào
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($categories->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $categories->links() }}
    </div>
@endif
{{-- AJAX delete handler: intercept delete forms and remove row without full page reload --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function(){
    function showFlash(type, message){
        var container = document.createElement('div');
        container.className = 'alert ' + (type === 'success' ? 'alert-success' : 'alert-danger') + ' alert-dismissible fade show';
        container.role = 'alert';
        container.innerHTML = '<span>' + message + '</span>' +
            '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
        var pageHeader = document.querySelector('.page-header');
        if(pageHeader) pageHeader.parentNode.insertBefore(container, pageHeader.nextSibling);
        setTimeout(function(){ try{ var bsAlert = new bootstrap.Alert(container); bsAlert.close(); }catch(e){} }, 4000);
    }

    document.querySelectorAll('.category-delete-form').forEach(function(form){
        form.addEventListener('submit', function(e){
            e.preventDefault();
            if(!confirm('Bạn chắc chắn muốn xóa danh mục này?')) return;

            var action = form.action;
            var formData = new FormData(form);
            // Ensure method spoofing for DELETE
            formData.set('_method', 'DELETE');

            fetch(action, {
                method: 'POST',
                headers: {'X-Requested-With': 'XMLHttpRequest'},
                body: formData
            }).then(function(response){
                if(response.ok) return response.text();
                return response.text().then(function(t){ throw new Error(t || 'Server error'); });
            }).then(function(){
                // Remove the table row containing this form
                var tr = form.closest('tr');
                if(tr) tr.parentNode.removeChild(tr);
                showFlash('success', 'Đã xóa danh mục.');
            }).catch(function(err){
                console.error(err);
                showFlash('error', 'Có lỗi khi xóa danh mục.');
            });
        });
    });
});
</script>
@endpush
@endsection
