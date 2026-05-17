@extends('layouts.admin')

@section('content')
<div class="admin-wrapper py-4">
    <div class="container-fluid">
        {{-- Header & Stats --}}
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="fw-bold text-dark mb-1"><i class="fas fa-users-cog me-2 text-primary"></i>Quản lý Tài Khoản</h2>
                <p class="text-secondary mb-0">Danh sách người dùng và phân quyền hệ thống</p>
            </div>
            <div class="user-stats-badge">
                <span class="text-muted small fw-bold text-uppercase me-2">Tổng cộng</span>
                <span class="badge bg-primary rounded-pill px-3">{{ $users->total() }} thành viên</span>
            </div>
        </div>

        {{-- Alerts --}}
        @if(session('success'))
            <div class="alert alert-custom alert-success animate__animated animate__fadeInDown">
                <div class="d-flex align-items-center">
                    <i class="fas fa-check-circle me-3 fs-4"></i>
                    <div>{{ session('success') }}</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Main Card Table --}}
        <div class="card user-card shadow-sm border-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Thành viên</th>
                            <th>Email</th>
                            <th>Vai trò</th>
                            <th>Ngày tham gia</th>
                            <th class="text-center pe-4">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm me-3 bg-light-primary text-primary fw-bold">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                        <div class="fw-bold text-dark">{{ $user->name }}</div>
                                    </div>
                                </td>
                                <td><span class="text-secondary">{{ $user->email }}</span></td>
                                <td>
                                    @if($user->is_employee)
                                        <span class="role-badge bg-soft-warning text-warning">
                                            <i class="fas fa-user-tie me-1"></i> Nhân viên
                                        </span>
                                    @elseif($user->is_admin)
                                        <span class="role-badge bg-soft-success text-success">
                                            <i class="fas fa-shield-alt me-1"></i> Admin
                                        </span>
                                    @else
                                        <span class="role-badge bg-soft-secondary text-secondary">
                                            <i class="fas fa-user me-1"></i> Khách hàng
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="small text-muted"><i class="far fa-calendar-alt me-1"></i>{{ $user->created_at->format('d M, Y') }}</div>
                                </td>
                                <td class="text-center pe-4">
                                    @if($user->id !== auth()->id())
                                        <div class="d-flex justify-content-center gap-2">
                                            <form action="{{ route('admin.users.toggleAdmin', $user->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn-action btn-promote" title="Thay đổi quyền">
                                                    @if($user->is_employee)
                                                        <i class="fas fa-user-minus"></i>
                                                    @else
                                                        <i class="fas fa-user-plus"></i>
                                                    @endif
                                                </button>
                                            </form>

                                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action btn-delete" 
                                                        onclick="return confirm('Xóa tài khoản này?');" title="Xóa">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="badge bg-light text-muted fw-normal border">Bạn</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <img src="https://flaticon.com" width="80" class="mb-3 opacity-50">
                                    <p class="text-muted">Không tìm thấy người dùng nào</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        <div class="d-flex justify-content-between align-items-center mt-4 px-2">
            <div class="small text-secondary">Hiển thị bản ghi {{ $users->firstItem() }} đến {{ $users->lastItem() }}</div>
            <div>
                {{ $users->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

<style>
    :root {
        --primary-color: #4361ee;
        --success-soft: #e8f5e9;
        --warning-soft: #fff3e0;
        --secondary-soft: #f5f5f5;
    }

    .admin-wrapper { background-color: #f8f9fc; min-height: 100vh; }

    /* Custom Table Style */
    .user-card { border-radius: 16px; overflow: hidden; }
    .table thead th {
        background-color: #fff;
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 1px;
        font-weight: 700;
        color: #adb5bd;
        padding: 20px 15px;
        border-bottom: 1px solid #f0f2f5;
    }
    .table tbody tr { transition: all 0.2s ease; }
    .table tbody tr:hover { background-color: #fcfdfe; }

    /* Avatar & Badge */
    .avatar-sm {
        width: 38px; height: 38px;
        display: flex; align-items: center; justify-content: center;
        border-radius: 10px; font-size: 14px;
    }
    .bg-light-primary { background-color: #eef2ff; color: var(--primary-color); }

    .role-badge {
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }
    .bg-soft-success { background-color: #dcfce7; color: #15803d !important; }
    .bg-soft-warning { background-color: #fef3c7; color: #b45309 !important; }
    .bg-soft-secondary { background-color: #f3f4f6; color: #4b5563 !important; }

    /* Buttons */
    .btn-action {
        width: 34px; height: 34px;
        border-radius: 8px; border: none;
        display: flex; align-items: center; justify-content: center;
        transition: all 0.2s;
    }
    .btn-promote { background-color: #e0e7ff; color: #4361ee; }
    .btn-promote:hover { background-color: #4361ee; color: #fff; transform: translateY(-2px); }
    
    .btn-delete { background-color: #fee2e2; color: #ef4444; }
    .btn-delete:hover { background-color: #ef4444; color: #fff; transform: translateY(-2px); }

    .alert-custom { border: none; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }

    /* Pagination Custom */
    .pagination { margin-bottom: 0; }
    .page-link { border: none; border-radius: 8px !important; margin: 0 3px; color: #666; }
    .page-item.active .page-link { background-color: var(--primary-color); }
</style>
@endsection
