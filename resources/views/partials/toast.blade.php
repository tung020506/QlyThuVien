<!-- Toast Notifications Container -->
<!--
        Hệ thống Toast toàn cục:
        - Sử dụng `Toast.show(message, type, duration)` để hiển thị thông báo từ JS.
            Ví dụ: `Toast.show('Đặt hàng thành công', 'success', 3000)`
        - Tại server side, có thể flash session('success'|'error'|'warning'|'info')
            và trang sẽ tự động hiển thị khi load (xem phần DOMContentLoaded ở cuối file).
        - File này chỉ chứa UI/JS cho toast; không thay đổi luồng server.
-->
<div class="toast-container"></div>

<style>
    /* Toast Notifications */
    .toast-container {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        pointer-events: none;
    }

    .toast {
        background: white;
        padding: 16px 24px;
        border-radius: 12px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 14px;
        max-width: 400px;
        min-height: 60px;
        pointer-events: auto;
        animation: slideIn 0.35s ease-out;
        border-left: 4px solid #059669;
    }

    .toast.error {
        border-left-color: #ef4444;
    }

    .toast.warning {
        border-left-color: #f59e0b;
    }

    .toast.info {
        border-left-color: #3b82f6;
    }

    .toast-icon {
        font-size: 22px;
        flex-shrink: 0;
    }

    .toast.success .toast-icon { color: #10b981; }
    .toast.error .toast-icon { color: #ef4444; }
    .toast.warning .toast-icon { color: #f59e0b; }
    .toast.info .toast-icon { color: #3b82f6; }

    .toast-content {
        flex: 1;
        font-weight: 500;
        color: #2b2d42;
        font-size: 15px;
    }

    .toast-close {
        background: none;
        border: none;
        color: #cbd5e1;
        cursor: pointer;
        padding: 4px;
        font-size: 18px;
        transition: color 0.2s;
        flex-shrink: 0;
    }

    .toast-close:hover {
        color: #64748b;
    }

    @keyframes slideIn {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    @keyframes slideOut {
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }

    .toast.hide {
        animation: slideOut 0.35s ease-out forwards;
    }

    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    .fa-spin {
        animation: spin 1s linear infinite !important;
    }

    /* Responsive */
    @media (max-width: 640px) {
        .toast-container {
            left: 10px;
            right: 10px;
        }

        .toast {
            max-width: 100%;
        }
    }
</style>

<script>
    // Global Toast notification system
    const Toast = {
        show: function(message, type = 'success', duration = 1000) {
            const container = document.querySelector('.toast-container');
            if (!container) return;
            
            const toast = document.createElement('div');
            toast.className = `toast ${type}`;
            
            const iconMap = {
                success: 'fa-circle-check',
                error: 'fa-exclamation-circle',
                warning: 'fa-triangle-exclamation',
                info: 'fa-circle-info'
            };
            
            toast.innerHTML = `
                <i class="fas ${iconMap[type]} toast-icon"></i>
                <span class="toast-content">${message}</span>
                <button class="toast-close" onclick="this.parentElement.classList.add('hide'); setTimeout(() => this.parentElement.remove(), 350);">
                    <i class="fas fa-xmark"></i>
                </button>
            `;
            
            container.appendChild(toast);
            
            if (duration > 0) {
                setTimeout(() => {
                    toast.classList.add('hide');
                    setTimeout(() => toast.remove(), 350);
                }, duration);
            }
        }
    };

    // Show session messages as toasts when page loads
    document.addEventListener('DOMContentLoaded', function() {
        @if(session('success'))
            Toast.show('{{ session('success') }}', 'success', 3000);
        @endif
        @if(session('error'))
            Toast.show('{{ session('error') }}', 'error', 5000);
        @endif
        @if(session('warning'))
            Toast.show('{{ session('warning') }}', 'warning', 5000);
        @endif
        @if(session('info'))
            Toast.show('{{ session('info') }}', 'info', 5000);
        @endif
    });
</script>
