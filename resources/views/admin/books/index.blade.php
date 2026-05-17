@extends('layouts.admin')

@section('title', 'Quản lý sách')

@section('content')
<div class="page-header">
    <div>
        <h1>Quản lý sách</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><i class="fas fa-book me-2"></i>Quản Lý Sách</li>
            </ol>
        </nav>
    </div>
    <div>
        <a href="{{ route('admin.books.create') }}" class="btn btn-admin-primary">
            <i class="fas fa-plus-circle me-2"></i>Thêm Sách Mới
        </a>
    </div>
</div>


    {{-- Hiển thị bảng danh sách sách hay thông báo trống --}}
    @if($books->count() > 0)
        <div class="admin-table">
            <table>
                <thead>
                    <tr>
                        <th style="width: 5%">#</th>
                        <th style="width: 12%">Mã Sách</th>
                        <th style="width: 20%">Tiêu Đề</th>
                        <th style="width: 15%">Tác Giả</th>
                        <th style="width: 12%">Danh Mục</th>
                        <th style="width: 8%">Số Lượng</th>
                        <th style="width: 8%">Có Sẵn</th>
                        <th style="width: 12%">Ảnh</th>
                        <th style="width: 20%; text-align: center;">Thao Tác</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Duyệt qua từng sách --}}
                    @foreach($books as $book)
                        <tr>
                            <td>{{ $book->id }}</td>
                            
                            {{-- Mã sách --}}
                            <td>
                                @if($book->code)
                                    <code style="background-color: #f0f4f8; padding: 0.25rem 0.5rem; border-radius: 3px; color: #d4956d; font-weight: 600;">{{ $book->code }}</code>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            
                            {{-- Tiêu đề sách --}}
                            <td><strong style="color: #2c3e50;">{{ $book->title }}</strong></td>
                            
                            {{-- Tác giả --}}
                            <td style="color: #666;">{{ $book->author ?? '—' }}</td>
                            
                            {{-- Danh mục sách --}}
                            <td>
                                @php
                                    // Display logic for category name in admin table:
                                    // 1) If the relation is loaded, use it.
                                    // 2) If $book->category is a model instance, use it.
                                    // 3) Otherwise, attempt to resolve legacy string values
                                    //    (match by slug or case-insensitive name), and
                                    //    fall back to the raw string.
                                    $displayCategory = null;
                                    if($book->relationLoaded('category') && $book->getRelation('category') instanceof \App\Models\Category) {
                                        $displayCategory = $book->getRelation('category')->name;
                                    } elseif($book->category instanceof \App\Models\Category) {
                                        $displayCategory = $book->category->name;
                                    } else {
                                        if(is_string($book->category) && trim($book->category) !== ''){
                                            $slug = \Illuminate\Support\Str::slug($book->category);
                                            $resolved = \App\Models\Category::where('slug', $slug)
                                                ->orWhereRaw('LOWER(name) = ?', [strtolower(trim($book->category))])
                                                ->first();
                                            $displayCategory = $resolved ? $resolved->name : $book->category;
                                        }
                                    }
                                @endphp
                                @if($displayCategory)
                                    <span class="badge-status badge-warning">{{ $displayCategory }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            
                            {{-- Số lượng tồn kho --}}
                            <td style="text-align: center; font-weight: 600;">{{ $book->quantity }}</td>
                            
                            {{-- Số lượng có sẵn để bán --}}
                            <td style="text-align: center;">
                                @if($book->available > 0)
                                    <span class="badge-status badge-success">{{ $book->available }}</span>
                                @else
                                    <span class="badge-status badge-danger">Hết</span>
                                @endif
                            </td>
                            
                            {{-- Ảnh bìa --}}
                            <td style="text-align: center;">
                                @if($book->cover_image)
                                    <img src="{{ asset('images/' . $book->cover_image) }}" alt="cover" class="book-thumbnail" style="max-height: 45px;">
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            
                            {{-- Thao tác --}}
                            <td style="text-align: center;">
                                <a href="{{ route('admin.books.edit', $book->id) }}" class="btn btn-sm btn-admin-secondary" title="Chỉnh sửa">
                                    <i class="fas fa-edit me-1"></i>Sửa
                                </a>
                                
                                <form action="{{ route('admin.books.destroy', $book->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-admin-danger" onclick="return confirm('Xóa sách &quot;{{ $book->title }}&quot;?')" title="Xóa sách">
                                        <i class="fas fa-trash me-1"></i>Xóa
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination (compact pill buttons + page info) --}}
        <div style="display:flex; align-items:center; gap:0.6rem; margin-top:0.75rem;">
            @if($books->onFirstPage())
                <a class="btn btn-pag btn-pag-secondary disabled" aria-disabled="true" title="Trang trước"><i class="fas fa-chevron-left"></i></a>
            @else
                <a href="{{ $books->previousPageUrl() }}" class="btn btn-pag btn-pag-secondary" title="Trang trước"><i class="fas fa-chevron-left"></i></a>
            @endif

            <span class="pagination-info" style="color:#475569; font-weight:700; font-size:0.95rem; min-width:110px; text-align:center;">Trang {{ $books->currentPage() }} / {{ $books->lastPage() }}</span>

            @if($books->hasMorePages())
                <a href="{{ $books->nextPageUrl() }}" class="btn btn-pag btn-pag-primary" title="Trang sau"><i class="fas fa-chevron-right"></i></a>
            @else
                <a class="btn btn-pag btn-pag-primary disabled" aria-disabled="true" title="Trang sau"><i class="fas fa-chevron-right"></i></a>
            @endif
        </div>
    @else
        {{-- Trống: Chưa có sách nào --}}
        <div class="admin-card">
            <div class="card-body empty-state">
                <i class="fas fa-inbox"></i>
                <p>Chưa có sách nào trong kho</p>
                <a href="{{ route('admin.books.create') }}" class="btn btn-admin-primary" style="margin-top: 1.5rem;">
                    <i class="fas fa-plus-circle me-2"></i>Thêm Sách Mới
                </a>
            </div>
        </div>
    @endif
@endsection
