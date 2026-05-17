<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Chỉnh sửa hồ sơ - Hệ thống Nhà sách</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --bg-page: #f3f4f6;
            --bg-card: #ffffff;
            --text-main: #111827;
            --text-muted: #6b7280;
            --border-color: #e5e7eb;
            --primary: #111827; /* Đen tuyền chuẩn Apple Style */
            --primary-hover: #374151;
            --danger: #ef4444;
            --danger-bg: #fef2f2;
            --success: #10b981;
            --success-bg: #ecfdf5;
            --info: #3b82f6;
            --info-bg: #eff6ff;
            --radius-md: 12px;
            --radius-lg: 16px;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-page);
            color: var(--text-main);
            min-height: 100vh;
            padding: 40px 20px;
            -webkit-font-smoothing: antialiased;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        /* Nút quay lại */
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--text-muted);
            text-decoration: none;
            margin-bottom: 24px;
            font-weight: 500;
            font-size: 0.95rem;
            transition: color 0.2s;
        }

        .back-link:hover {
            color: var(--text-main);
        }

        /* Tiêu đề trang */
        .page-header {
            margin-bottom: 30px;
        }

        .page-header h1 {
            font-size: 2rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--text-main);
            margin-bottom: 8px;
        }

        .page-header p {
            color: var(--text-muted);
            font-size: 1rem;
        }

        /* Card chứa Form */
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            padding: 35px;
            margin-bottom: 30px;
        }

        .card-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-main);
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 15px;
        }

        /* ----- FORMS ----- */
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            color: #374151;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 14px 16px;
            border: 1.5px solid #d1d5db;
            border-radius: var(--radius-md);
            font-family: 'Inter', sans-serif;
            font-size: 0.95rem;
            color: var(--text-main);
            background-color: #f9fafb;
            transition: all 0.2s ease;
            resize: vertical;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            background-color: var(--bg-card);
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(17, 24, 39, 0.1);
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: #9ca3af;
        }

        /* ----- STYLE CHO INPUT READONLY (KHÔNG THỂ CHỈNH SỬA) ----- */
        .form-group input[readonly] {
            background-color: #e5e7eb; /* Xám sẫm hơn một chút */
            color: #6b7280; /* Chữ xám */
            cursor: not-allowed; /* Chuột thành hình cấm */
            border-color: #d1d5db;
        }

        .form-group input[readonly]:focus {
            box-shadow: none; /* Tắt hiệu ứng sáng viền khi click vào */
            border-color: #d1d5db;
            background-color: #e5e7eb;
        }

        /* Lỗi validate dưới input */
        .field-error {
            display: block;
            color: var(--danger);
            font-size: 0.85rem;
            margin-top: 6px;
            font-weight: 500;
        }

        /* Nút bấm */
        .btn {
            padding: 14px 28px;
            border-radius: var(--radius-md);
            font-weight: 600;
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
            float: right; 
        }

        .btn-primary:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
            box-shadow: var(--shadow-md);
        }

        .clearfix::after {
            content: "";
            clear: both;
            display: table;
        }

        /* ----- ALERTS & MESSAGES ----- */
        .alert {
            padding: 16px;
            border-radius: var(--radius-md);
            margin-bottom: 25px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            font-size: 0.95rem;
            line-height: 1.5;
        }
        .alert i { margin-top: 2px; }

        .alert-success {
            background: var(--success-bg);
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .alert-error {
            background: var(--danger-bg);
            color: #991b1b;
            border: 1px solid #fca5a5;
        }

        .error-list {
            background: var(--danger-bg);
            border: 1px solid #fca5a5;
            color: #991b1b;
            padding: 16px;
            border-radius: var(--radius-md);
            margin-bottom: 25px;
            font-size: 0.95rem;
        }

        .error-list strong {
            display: block;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .error-list ul {
            margin: 0;
            padding-left: 28px;
        }

        .error-list li { margin-bottom: 4px; }

        .info-box {
            background: var(--info-bg);
            border: 1px solid #bfdbfe;
            padding: 16px;
            border-radius: var(--radius-md);
            margin-bottom: 25px;
            color: #1e40af;
            font-size: 0.9rem;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .form-row { grid-template-columns: 1fr; gap: 0; }
            .btn-primary { width: 100%; float: none; }
            .card { padding: 25px 20px; }
            .page-header h1 { font-size: 1.75rem; }
        }
    </style>
</head>

<body>

<div class="container">
    {{-- Nút Quay Lại --}}
    <a href="{{ route('dashboard') }}" class="back-link">
        <i class="fas fa-arrow-left"></i> Quay lại Bảng điều khiển
    </a>

    {{-- Tiêu đề --}}
    <div class="page-header">
        <h1>Chỉnh sửa hồ sơ</h1>
        <p>Quản lý thông tin liên hệ và cài đặt bảo mật cho tài khoản của bạn.</p>
    </div>

    {{-- Toast Container --}}
    @include('partials.toast')

    {{-- Thông báo chung --}}
    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    <script>
        // Preview avatar khi người dùng chọn file
        function previewAvatar(event) {
            const file = event.target.files[0];
            const fileNameDisplay = document.getElementById('fileNameDisplay');
            const uploadButtons = document.getElementById('uploadButtons');
            const avatarPreview = document.getElementById('avatarPreview');
            const avatarContainer = document.getElementById('avatarContainer');

            if (file) {
                // Validate file type
                const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
                if (!validTypes.includes(file.type)) {
                    alert('Vui lòng chọn định dạng ảnh hợp lệ (JPEG, PNG, JPG, GIF)');
                    event.target.value = '';
                    fileNameDisplay.textContent = '';
                    uploadButtons.style.display = 'none';
                    return;
                }

                // Validate file size (5MB)
                if (file.size > 5 * 1024 * 1024) {
                    alert('Kích thước ảnh không được vượt quá 5MB');
                    event.target.value = '';
                    fileNameDisplay.textContent = '';
                    uploadButtons.style.display = 'none';
                    return;
                }

                // Show file name
                fileNameDisplay.textContent = `✓ ${file.name}`;
                fileNameDisplay.style.color = 'var(--success)';

                // Show preview
                const reader = new FileReader();
                reader.onload = function (e) {
                    if (!avatarPreview) {
                        const preview = document.createElement('img');
                        preview.id = 'avatarPreview';
                        preview.src = e.target.result;
                        preview.style.cssText = 'width: 100%; height: 100%; object-fit: cover;';
                        avatarContainer.innerHTML = '';
                        avatarContainer.appendChild(preview);
                    } else {
                        avatarPreview.src = e.target.result;
                    }
                };
                reader.readAsDataURL(file);

                // Show upload buttons
                uploadButtons.style.display = 'flex';
            }
        }

        // Hủy upload
        function cancelAvatarUpload() {
            document.getElementById('avatar').value = '';
            document.getElementById('fileNameDisplay').textContent = '';
            document.getElementById('uploadButtons').style.display = 'none';
            
            // Restore original avatar if exists
            const avatarContainer = document.getElementById('avatarContainer');
            const avatarPreview = document.getElementById('avatarPreview');
            if (avatarPreview && avatarPreview.src.includes('/storage/')) {
                // Already showing original
            } else {
                avatarContainer.innerHTML = '<div style="text-align: center;"><i class="fas fa-user" style="font-size: 2rem; color: #9ca3af;"></i></div>';
            }
        }
    </script>

    <div class="card clearfix">
        <h2 class="card-title">
            <i class="fas fa-image"></i> Hình đại diện
        </h2>

        <div style="display: flex; align-items: center; gap: 30px; margin-bottom: 30px;">
            <!-- Avatar hiện tại -->
            <div style="display: flex; flex-direction: column; align-items: center; gap: 10px;">
                <div id="avatarContainer" style="width: 120px; height: 120px; border-radius: 50%; border: 3px solid #e5e7eb; display: flex; align-items: center; justify-content: center; background: #f9fafb; overflow: hidden;">
                    @if($user->avatar)
                        <img id="avatarPreview" src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        <div style="text-align: center;">
                            <i class="fas fa-user" style="font-size: 2rem; color: #9ca3af;"></i>
                        </div>
                    @endif
                </div>
                <small style="color: var(--text-muted); font-size: 0.8rem;">Hình đại diện hiện tại</small>
            </div>

            <!-- Form upload -->
            <div style="flex: 1;">
                <form action="{{ route('profile.uploadAvatar') }}" method="POST" enctype="multipart/form-data" id="avatarForm">
                    @csrf
                    
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label for="avatar" style="cursor: pointer; display: inline-block; padding: 12px 24px; background: var(--primary); color: white; border-radius: var(--radius-md); font-weight: 600; transition: all 0.2s;">
                            <i class="fas fa-upload" style="margin-right: 6px;"></i> Chọn ảnh
                        </label>
                        <input type="file" id="avatar" name="avatar" accept="image/*" style="display: none;" onchange="previewAvatar(event)">
                        <div id="fileNameDisplay" style="margin-top: 10px; color: var(--text-muted); font-size: 0.9rem;"></div>
                    </div>

                    <div id="uploadButtons" style="display: none; display: flex; gap: 10px; margin-top: 15px;">
                        <button type="submit" class="btn btn-primary" style="float: none; background: var(--success);">
                            <i class="fas fa-check"></i> Lưu ảnh
                        </button>
                        <button type="button" class="btn" onclick="cancelAvatarUpload()" style="background: #e5e7eb; color: var(--text-main); float: none;">
                            <i class="fas fa-times"></i> Hủy
                        </button>
                    </div>

                    @error('avatar')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </form>

                @if($user->avatar)
                    <form action="{{ route('profile.deleteAvatar') }}" method="POST" style="display: inline; margin-top: 10px;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn" style="background: #fee2e2; color: var(--danger); padding: 8px 16px; font-size: 0.85rem; float: none;" onclick="return confirm('Bạn có chắc chắn muốn xóa hình đại diện này không?')">
                            <i class="fas fa-trash"></i> Xóa ảnh
                        </button>
                    </form>
                @endif

                <div style="margin-top: 15px; padding: 12px; background: var(--info-bg); border-radius: var(--radius-md); color: var(--text-muted); font-size: 0.85rem; border: 1px solid #bfdbfe;">
                    <i class="fas fa-info-circle" style="margin-right: 6px;"></i> Hỗ trợ: JPEG, PNG, JPG, GIF (Tối đa 5MB)
                </div>
            </div>
        </div>

        <hr style="border: none; border-top: 1px solid var(--border-color); margin: 0;">
    </div>

    <div class="card clearfix">
        <h2 class="card-title">
            Thông tin cá nhân
        </h2>

        @if($errors->any())
            <div class="error-list">
                <strong><i class="fas fa-exclamation-circle"></i> Có lỗi xảy ra:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-row">
                <div class="form-group">
                    <label for="name">Họ và tên</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" placeholder="Nhập họ và tên" required>
                </div>

                <div class="form-group">
                    <label for="email">Địa chỉ Email <span style="color: var(--text-muted); font-weight: 400; font-size: 0.8rem; margin-left: 4px;">(Không thể thay đổi)</span></label>
                    <input type="email" id="email" name="email" value="{{ $user->email }}" readonly title="Email là thông tin định danh nên không thể thay đổi">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="phone">Số điện thoại</label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="Ví dụ: 0987654321">
                </div>
            </div>

            <div class="form-group">
                <label for="address">Địa chỉ chi tiết</label>
                <textarea id="address" name="address" rows="3" placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành phố">{{ old('address', $user->address) }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                Lưu thông tin
            </button>
        </form>
    </div>

    <div class="card clearfix">
        <h2 class="card-title">
            Bảo mật tài khoản
        </h2>

        <div class="info-box">
            <i class="fas fa-shield-alt" style="margin-top: 2px;"></i> 
            <div>Để đảm bảo an toàn, mật khẩu mới của bạn cần chứa ít nhất 8 ký tự. Lời khuyên: Hãy sử dụng kết hợp chữ hoa, chữ thường và số.</div>
        </div>

        <form action="{{ route('profile.changePassword') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="current_password">Mật khẩu hiện tại</label>
                <input type="password" id="current_password" name="current_password" placeholder="Nhập mật khẩu đang sử dụng" required>
                @error('current_password')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="new_password">Mật khẩu mới</label>
                    <input type="password" id="new_password" name="new_password" placeholder="Tối thiểu 8 ký tự" required>
                    @error('new_password')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="new_password_confirmation">Xác nhận mật khẩu mới</label>
                    <input type="password" id="new_password_confirmation" name="new_password_confirmation" placeholder="Nhập lại mật khẩu mới" required>
                    @error('new_password_confirmation')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                Đổi mật khẩu
            </button>
        </form>
    </div>
</div>

</body>
</html>