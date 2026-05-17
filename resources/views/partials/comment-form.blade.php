<!-- Form Bình Luận Sách -->
<div class="comment-form-container">
    <h3 class="comment-form-title">
        <i class="fas fa-pen"></i> Bình luận về cuốn sách này
    </h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('comments.store') }}" method="POST" class="comment-form">
        @csrf

        <input type="hidden" name="book_id" value="{{ $book->id }}">

        <!-- Đánh giá sao -->
        <div class="form-group">
            <label for="rating" class="form-label">Đánh giá:</label>
            <div class="star-rating">
                @for ($i = 1; $i <= 5; $i++)
                    <input type="radio" name="rating" id="star{{ $i }}" value="{{ $i }}"
                        {{ old('rating') == $i ? 'checked' : '' }} required>
                    <label for="star{{ $i }}" class="star-label">
                        <i class="fas fa-star"></i>
                    </label>
                @endfor
            </div>
            @error('rating')
                <span class="error-text">{{ $message }}</span>
            @enderror
        </div>

        <!-- Nội dung bình luận -->
        <div class="form-group">
            <label for="content" class="form-label">Nội dung bình luận:</label>
            <textarea name="content" id="content" class="form-control" rows="5" placeholder="Chia sẻ cảm nhận của bạn về cuốn sách..."
                required>{{ old('content') }}</textarea>
            <span class="char-count">0/1000</span>
            @error('content')
                <span class="error-text">{{ $message }}</span>
            @enderror
        </div>

        <!-- Nút submit -->
        <button type="submit" class="btn-submit">
            <i class="fas fa-paper-plane"></i> Gửi bình luận
        </button>
    </form>
</div>

<style>
    .comment-form-container {
        background: #fff;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        margin-bottom: 30px;
    }

    .comment-form-title {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 20px;
        color: #3d5afe;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        display: block;
        font-weight: 600;
        margin-bottom: 8px;
        color: #2c3e50;
    }

    /* Star Rating */
    .star-rating {
        display: flex;
        gap: 15px;
        font-size: 28px;
    }

    .star-rating input {
        display: none;
    }

    .star-label {
        cursor: pointer;
        color: #ddd;
        transition: color 0.2s;
    }

    .star-rating input:checked ~ .star-label,
.star-label:hover,
    .star-label:hover ~ .star-label {
        color: #ffc107;
    }

    /* Textarea */
    .form-control {
        width: 100%;
        padding: 12px;
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        font-family: inherit;
        font-size: 14px;
        resize: vertical;
        transition: border-color 0.3s;
    }

    .form-control:focus {
        outline: none;
        border-color: #3d5afe;
        box-shadow: 0 0 0 3px rgba(61, 90, 254, 0.1);
    }

    .char-count {
        display: block;
        text-align: right;
        font-size: 12px;
        color: #999;
        margin-top: 5px;
    }

    .error-text {
        color: #d32f2f;
        font-size: 12px;
        margin-top: 5px;
        display: block;
    }

    .alert {
        padding: 15px;
        border-radius: 10px;
        margin-bottom: 20px;
    }

    .alert-danger {
        background: #ffebee;
        color: #c62828;
        border: 1px solid #ef5350;
    }

    /* Button Submit */
    .btn-submit {
        background: linear-gradient(135deg, #3d5afe, #5c6bc0);
        color: white;
        border: none;
        padding: 12px 30px;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        transition: transform 0.2s, box-shadow 0.2s;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(61, 90, 254, 0.3);
    }
</style>

<script>
    // Cập nhật bộ đếm ký tự
    const contentInput = document.getElementById('content');
    if (contentInput) {
        contentInput.addEventListener('input', function () {
            document.querySelector('.char-count').textContent = this.value.length + '/1000';
        });
    }
</script>
