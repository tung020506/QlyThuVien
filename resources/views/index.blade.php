{{--
    View: index.blade.php
    Mô tả: Template hiển thị giỏ hàng phong cách Modern E-commerce
    - Hiển thị danh sách sản phẩm trong giỏ, tổng tiền, và modal voucher
    - Voucher modal hỗ trợ hai tab: 'Ưu đãi hôm nay' (available) và 'Đã lưu' (saved)
    - Lưu ý: input voucher ở trang checkout đã bị loại bỏ; việc áp dụng voucher thực hiện từ modal hoặc sidebar
--}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="cart-page-wrapper">
    <div class="cart-container">
        <div class="cart-header">
            <h1 class="cart-title"><i class="fas fa-shopping-cart text-primary mr-2"></i> Giỏ hàng của bạn</h1>
            @if($carts->count() > 0)
                <span class="cart-count">Đang có <strong>{{ $carts->count() }}</strong> sản phẩm</span>
            @endif
            <!-- Voucher feature removed -->
        </div>

        @if($carts->count() > 0)
            <div class="cart-layout">
                <div class="cart-items-section">
                    <div class="box-card mb-4">
                        <div class="table-header-block">
                            <div class="col-product">Sản phẩm</div>
                            <div class="col-price-unit text-center">Đơn giá</div>
                            <div class="col-qty text-center">Số lượng</div>
                            <div class="col-price-total text-right">Thành tiền</div>
                            <div class="col-action text-center"><i class="fas fa-cog"></i></div>
                        </div>

                        @php $total = 0; @endphp
                        
                        @foreach($carts as $id => $item)
                            @php $total += $item['price'] * $item['quantity']; @endphp

                            <div class="cart-item-row" data-id="{{ $id }}" data-price="{{ $item['price'] }}">
                                <div class="col-product product-info">
                                    <div class="product-img">
                                        @if(!empty($item['image']))
                                            <img src="{{ asset('images/' . $item['image']) }}" alt="{{ $item['name'] }}">
                                        @else
                                            <div class="no-image"><i class="fas fa-image"></i></div>
                                        @endif
                                    </div>
                                    <div class="product-details">
                                        <a href="#" class="product-name">{{ $item['name'] }}</a>
                                        <div class="product-meta">Bản in tiêu chuẩn</div>
                                    </div>
                                </div>

                                <div class="col-price-unit text-center">
                                    <span class="unit-price">{{ number_format($item['price'], 0, ',', '.') }} đ</span>
                                </div>

                                <div class="col-qty text-center">
                                    <div class="qty-control">
                                        <button type="button" class="qty-btn btn-decr"><i class="fas fa-minus"></i></button>
                                        <input type="number" class="qty-input" value="{{ $item['quantity'] }}" min="1">
                                        <button type="button" class="qty-btn btn-incr"><i class="fas fa-plus"></i></button>
                                    </div>
                                </div>

                                <div class="col-price-total text-right">
                                    <span class="item-subtotal text-orange">{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }} đ</span>
                                </div>

                                <div class="col-action text-center">
                                    <form action="{{ route('cart.remove', $id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn-delete" title="Xóa sản phẩm">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <a href="/" class="btn-outline-primary">
                        <i class="fas fa-chevron-left mr-1"></i> Chọn thêm sách khác
                    </a>
                </div>

                <div class="cart-summary-section">
                    
                    <!-- Voucher feature removed: simplified summary only -->

                    <div class="box-card sticky-summary">
                        <h4 class="box-title">Thông tin đơn hàng</h4>

                        <div class="summary-row mt-3">
                            <span class="label text-muted">Tạm tính</span>
                            <span class="value summary-subtotal">{{ number_format($total, 0, ',', '.') }} đ</span>
                        </div>

                        <div class="summary-row">
                            <span class="label text-muted">Phí giao hàng</span>
                            <span class="value text-success fw-bold" id="shippingAmount">Miễn phí</span>
                        </div>

                        <!-- Voucher discount removed -->

                        <div class="dash-divider"></div>

                        <div class="summary-row total-row">
                            <span class="label">Tổng cộng</span>
                            <span class="value total-amount text-orange">{{ number_format($total, 0, ',', '.') }} đ</span>
                        </div>
                        <div class="text-right mb-4">
                            <small class="text-muted">(Đã bao gồm VAT nếu có)</small>
                        </div>

                        <a href="{{ route('checkout') }}" class="btn-checkout-orange">
                            TIẾN HÀNH ĐẶT HÀNG
                        </a>
                    </div>

                    <div class="trust-block mt-3">
                        <div class="trust-item">
                            <i class="fas fa-shield-check text-primary"></i>
                            <span>Bảo mật thông tin 100%</span>
                        </div>
                        <div class="trust-item">
                            <i class="fas fa-box-open text-primary"></i>
                            <span>Đổi trả trong 7 ngày</span>
                        </div>
                    </div>

                </div>
            </div>
        @else
            <div class="box-card empty-cart-box">
                <img src="https://cdn-icons-png.flaticon.com/512/11329/11329060.png" alt="Empty Cart" class="empty-img">
                <h2 class="empty-title">Chưa có sản phẩm nào trong giỏ hàng</h2>
                <p class="empty-desc text-muted">Cùng khám phá hàng ngàn tựa sách hay đang chờ đón bạn.</p>
                <a href="/" class="btn-checkout-orange d-inline-block px-5 py-3 mt-3 w-auto">
                    MUA SẮM NGAY
                </a>
            </div>
        @endif
    </div>
</div>

{{-- CSS Style Modern E-commerce --}}
<style>
/* Reset cơ bản để không bị tràn viền */
*, *::before, *::after {
    box-sizing: border-box;
}

@import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap');

:root {
    --bg-page: #f4f6f8; 
    --bg-box: #ffffff;
    --text-main: #333333;
    --text-muted: #757575;
    --border-color: #e0e0e0;
    --primary: #1a73e8; /* Xanh Navy nhạt / Royal Blue */
    --primary-hover: #1557b0;
    --orange: #f57224; /* Cam Shopee/Tiki */
    --orange-hover: #d05b1c;
    --danger: #ff4d4f;
    --success: #2e7d32;
}

body {
    background-color: var(--bg-page);
    font-family: 'Roboto', sans-serif;
    color: var(--text-main);
    margin: 0;
}

/* Utilities */
.text-primary { color: var(--primary); }
.text-orange { color: var(--orange); }
.text-muted { color: var(--text-muted); }
.text-success { color: var(--success); }
.text-center { text-align: center; }
.text-right { text-align: right; }
.fw-bold { font-weight: 700; }
.mt-3 { margin-top: 1rem; }
.mt-4 { margin-top: 1.5rem; }
.mb-3 { margin-bottom: 1rem; }
.mb-4 { margin-bottom: 1.5rem; }
.mr-1 { margin-right: 0.25rem; }
.mr-2 { margin-right: 0.5rem; }
.d-inline-block { display: inline-block; }
.w-auto { width: auto !important; }
.px-5 { padding-left: 3rem; padding-right: 3rem; }
.py-3 { padding-top: 1rem; padding-bottom: 1rem; }

/* Wrapper & Container */
.cart-page-wrapper {
    background-color: var(--bg-page);
    min-height: 100vh;
    padding-top: 40px;
    padding-bottom: 80px;
}
.cart-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 15px;
}

/* Header */
.cart-header {
    display: flex;
    align-items: flex-end;
    gap: 15px;
    margin-bottom: 25px;
}
.cart-title {
    font-size: 1.8rem;
    font-weight: 700;
    margin: 0;
    color: #212121;
    text-transform: uppercase;
}
.cart-count {
    font-size: 1rem;
    color: var(--text-muted);
    margin-bottom: 3px;
}

/* Layout */
.cart-layout {
    display: grid;
    grid-template-columns: 1fr 380px;
    gap: 20px;
    align-items: start;
}

/* Box Card chung để lấp khoảng trống */
.box-card {
    background: var(--bg-box);
    border-radius: 8px;
    box-shadow: 0 1px 2px 0 rgba(60,64,67,0.1), 0 2px 6px 2px rgba(60,64,67,0.05);
    padding: 20px;
}

/* Table Header có nền xám */
.table-header-block {
    display: grid;
    grid-template-columns: 4fr 2fr 2fr 2fr 1fr;
    align-items: center;
    background-color: #f8f9fa;
    padding: 12px 15px;
    border-radius: 6px;
    font-size: 0.9rem;
    font-weight: 500;
    color: var(--text-muted);
    margin-bottom: 10px;
}

/* Item Row */
.cart-item-row {
    display: grid;
    grid-template-columns: 4fr 2fr 2fr 2fr 1fr;
    align-items: center;
    padding: 20px 15px;
    border-bottom: 1px solid var(--border-color);
}
.cart-item-row:last-child { border-bottom: none; }

/* Cột Sản phẩm */
.product-info { display: flex; gap: 15px; }
.product-img {
    width: 80px; height: 110px;
    border: 1px solid var(--border-color); border-radius: 4px;
    overflow: hidden; flex-shrink: 0;
}
.product-img img { width: 100%; height: 100%; object-fit: cover; }
.no-image {
    width: 100%; height: 100%; background: #eeeeee;
    display: flex; align-items: center; justify-content: center;
    color: #bdbdbd; font-size: 1.5rem;
}
.product-details { display: flex; flex-direction: column; justify-content: center; }
.product-name {
    font-size: 1rem; font-weight: 500;
    color: var(--text-main); text-decoration: none; line-height: 1.4;
    display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
}
.product-name:hover { color: var(--primary); }
.product-meta { font-size: 0.85rem; color: var(--text-muted); margin-top: 5px; }

/* Đơn giá & Thành tiền */
.unit-price { font-size: 0.95rem; font-weight: 500; color: #616161; }
.item-subtotal { font-weight: 700; font-size: 1.1rem; }

/* Số lượng */
.qty-control {
    display: inline-flex; align-items: center;
    border: 1px solid var(--border-color); border-radius: 4px;
    background: #fff; overflow: hidden;
}
.qty-btn {
    width: 30px; height: 30px; border: none; background: #fafafa;
    color: var(--text-muted); font-size: 0.85rem; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    transition: 0.2s;
}
.qty-btn:hover { background: #eeeeee; color: var(--text-main); }
.qty-input {
    width: 40px; height: 30px; border: none;
    border-left: 1px solid var(--border-color); border-right: 1px solid var(--border-color);
    text-align: center; font-weight: 500; font-size: 0.95rem; color: var(--text-main); outline: none;
}
input[type="number"]::-webkit-inner-spin-button,
input[type="number"]::-webkit-outer-spin-button { -webkit-appearance: none; margin: 0; }

/* Nút xóa */
.btn-delete {
    background: transparent; border: none;
    color: #bdbdbd; font-size: 1.1rem; cursor: pointer;
    transition: 0.2s; padding: 5px;
}
.btn-delete:hover { color: var(--danger); }

/* Summary block styles */
.sticky-summary { position: sticky; top: 20px; }
.box-title { font-size: 1.1rem; font-weight: 500; margin: 0 0 15px 0; border-bottom: 1px solid #eeeeee; padding-bottom: 10px; }

/* Dòng tổng kết */
.summary-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; font-size: 1rem; }
.dash-divider { border-bottom: 1px dashed var(--border-color); margin: 15px 0; }
.total-row .label { font-size: 1.1rem; font-weight: 500; }
.total-amount { font-size: 1.6rem; font-weight: 700; }

/* Các nút điều hướng */
.btn-checkout-orange {
    display: block; width: 100%; background-color: var(--orange); color: #ffffff;
    text-align: center; padding: 14px 20px; border-radius: 4px; 
    font-size: 1.1rem; font-weight: 700; text-decoration: none;
    border: none; transition: 0.2s;
}
.btn-checkout-orange:hover { background-color: var(--orange-hover); }

.btn-outline-primary {
    display: inline-block; border: 1px solid var(--primary); color: var(--primary);
    background: transparent; padding: 10px 20px; border-radius: 4px;
    font-weight: 500; text-decoration: none; transition: 0.2s;
}
.btn-outline-primary:hover { background: #f0f4f8; }

/* Trust Block */
.trust-block {
    display: flex; flex-direction: column; gap: 10px;
    background: transparent; padding: 0 10px;
}
.trust-item {
    display: flex; align-items: center; gap: 10px;
    font-size: 0.9rem; color: var(--text-muted);
}
.trust-item i { font-size: 1.1rem; }

/* Empty State */
.empty-cart-box {
    text-align: center; padding: 80px 20px;
    display: flex; flex-direction: column; align-items: center;
}
.empty-img { width: 160px; opacity: 0.8; margin-bottom: 20px; }
.empty-title { font-size: 1.5rem; font-weight: 500; margin-bottom: 10px; }

/* Responsive */
@media (max-width: 992px) {
    .cart-layout { grid-template-columns: 1fr; }
    .sticky-summary { position: static; }
}
@media (max-width: 768px) {
    .table-header-block { display: none; }
    .cart-item-row { 
        grid-template-columns: 1fr; gap: 15px; position: relative; padding-bottom: 60px;
    }
    .col-price-unit { display: none; }
    .col-qty { justify-self: start; }
    .col-price-total { position: absolute; bottom: 20px; right: 15px; }
    .col-action { position: absolute; top: 20px; right: 15px; }
}
</style>

{{-- JavaScript --}}
<script>
    (function(){
        const token = '{{ csrf_token() }}';

        function formatCurrency(n){
            return new Intl.NumberFormat('vi-VN').format(n) + ' đ';
        }

        window.recalcTotals = function(){
            let total = 0;
            document.querySelectorAll('.cart-item-row').forEach(function(row){
                const price = Number(row.getAttribute('data-price')) || 0;
                const qty = Number(row.querySelector('.qty-input').value) || 0;
                const subtotal = price * qty;
                const subtotalEl = row.querySelector('.item-subtotal');
                if(subtotalEl) subtotalEl.textContent = formatCurrency(subtotal);
                total += subtotal;
            });

            document.querySelectorAll('.summary-subtotal').forEach(function(el){ el.textContent = formatCurrency(total); });
            // shipping currently shown as 'Miễn phí' in UI; final equals subtotal
            const totalEls = document.querySelectorAll('.total-amount');
            totalEls.forEach(function(el){ el.textContent = formatCurrency(total); });
        }

        function getTotalQuantityInCart() {
            let total = 0;
            document.querySelectorAll('.qty-input').forEach(function(input) {
                total += Number(input.value) || 0;
            });
            return total;
        }

        function showLimitMessage() {
            const alertBox = document.createElement('div');
            alertBox.style.cssText = `
                position: fixed; top: 20px; right: 20px;
                background: #fff; border-left: 4px solid var(--orange);
                padding: 15px 20px; border-radius: 4px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                z-index: 10000; font-family: 'Roboto', sans-serif;
                font-size: 0.95rem; font-weight: 500; color: #333;
                display: flex; align-items: center; gap: 10px;
            `;
            alertBox.innerHTML = `
                <i class="fas fa-exclamation-triangle text-orange"></i>
                <span>Tối đa 30 sản phẩm cho một lần đặt!</span>
                <button onclick="this.parentElement.remove()" style="background:none; border:none; color:#999; cursor:pointer; font-size:1.1rem; margin-left: 10px;">&times;</button>
            `;
            document.body.appendChild(alertBox);
            setTimeout(() => { if(document.body.contains(alertBox)) alertBox.remove(); }, 4000);
        }

        function sendUpdate(id, qty){
            return fetch('/cart/update/' + id, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ quantity: qty })
            }).then(function(resp){
                return resp.json().catch(function(){ return { success: resp.ok }; });
            }).catch(function(){ return { success: false }; });
        }

        document.addEventListener('click', function(e){
            const btn = e.target.closest('.qty-btn');
            if(btn){
                const isIncr = btn.classList.contains('btn-incr');
                const ctrl = btn.closest('.qty-control');
                const input = ctrl.querySelector('.qty-input');
                let val = Number(input.value) || 0;
                val = isIncr ? val + 1 : Math.max(1, val - 1);

                if (val > 0) {
                    const totalQty = getTotalQuantityInCart();
                    const currentQty = Number(input.value) || 0;
                    const diff = val - currentQty;
                    if (totalQty + diff > 30) { showLimitMessage(); return; }
                }

                if (val > 30) val = 30;
                input.value = val;

                const row = btn.closest('.cart-item-row');
                const id = row.getAttribute('data-id');
                sendUpdate(id, val).then(function(res){
                    if(res && res.success && res.removed){ row.remove(); }
                    window.recalcTotals();
                });
            }
        });

        document.addEventListener('change', function(e){
            if(e.target.matches('.qty-input')){
                const input = e.target;
                let val = Number(input.value) || 0;

                if (val > 0) {
                    const totalQty = getTotalQuantityInCart();
                    const currentQty = Number(input.value) || 0;
                    const diff = val - currentQty;
                    if (totalQty + diff > 30) { showLimitMessage(); input.value = currentQty; return; }
                }

                if (val < 1) val = 1;
                if (val > 30) val = 30;
                input.value = val;

                const row = input.closest('.cart-item-row');
                const id = row.getAttribute('data-id');
                sendUpdate(id, val).then(function(res){
                    if(res && res.success && res.removed){ row.remove(); }
                    window.recalcTotals();
                });
            }
        });

        document.addEventListener('DOMContentLoaded', function(){
            window.recalcTotals();
        });
    })();
</script>