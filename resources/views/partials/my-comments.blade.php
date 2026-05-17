<!-- Phần bình luận của tôi trong Dashboard -->
<section class="my-comments-section">
    <div class="section-header">
        <h2 class="section-title">
            <i class="fas fa-comments"></i> Bình luận của tôi
        </h2>
        <span class="badge">{{ $comments->total() }}</span>
    </div>

    @if ($comments->count() > 0)
        <div class="comments-list">
            @foreach ($comments as $comment)
                <div class="comment-card">
                    <!-- Header Comment -->
                    <div class="comment-header">
                        <div class="comment-book-info">
                            <h4 class="book-title">{{ $comment->book->title }}</h4>
                            <p class="comment-date">
                                <i class="fas fa-calendar"></i>
                                {{ $comment->created_at->format('d/m/Y H:i') }}
                            </p>
                        </div>

                        <!-- Rating -->
                        <div class="comment-rating">
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= $comment->rating)
                                    <i class="fas fa-star star-filled"></i>
                                @else
                                    <i class="fas fa-star star-empty"></i>
                                @endif
                            @endfor
                            <span class="rating-text">{{ $comment->rating }}/5</span>
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="comment-content">
                        <p>{{ $comment->content }}</p>
                    </div>

                    <!-- Actions -->
                    <div class="comment-actions">
                        <button class="btn-edit" data-comment-id="{{ $comment->id }}"
                            onclick="editComment({{ $comment->id }}, {{ $comment->book->id }})">
                            <i class="fas fa-edit"></i> Sửa
                        </button>

                        <form action="{{ route('comments.destroy', $comment->id) }}" method="POST"
                            style="display: inline-block;"
                            onsubmit="return confirm('Bạn có chắc muốn xóa bình luận này?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete">
                                <i class="fas fa-trash"></i> Xóa
                            </button>
                        </form>
                    </div>

                    <!-- Update: Nếu updated_at khác created_at -->
                    @if ($comment->updated_at != $comment->created_at)
                        <div class="comment-updated">
<small>Cập nhật lần cuối: {{ $comment->updated_at->format('d/m/Y H:i') }}</small>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if ($comments->hasPages())
            <div class="pagination-wrapper">
                {{ $comments->links() }}
            </div>
        @endif
    @else
        <div class="empty-state">
            <i class="fas fa-comment-slash"></i>
            <p>Bạn chưa có bình luận nào.</p>
            <a href="{{ route('home') }}" class="btn-primary">
                <i class="fas fa-book"></i> Xem sách và bình luận
            </a>
        </div>
    @endif
</section>

<style>
    .my-comments-section {
        background: #fff;
        padding: 30px;
        border-radius: 20px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        margin-top: 30px;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f0f2f5;
    }

    .section-title {
        font-size: 20px;
        font-weight: 700;
        color: #3d5afe;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .badge {
        background: linear-gradient(135deg, #3d5afe, #5c6bc0);
        color: white;
        padding: 5px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 14px;
    }

    /* Comments List */
    .comments-list {
        display: grid;
        gap: 20px;
    }

    .comment-card {
        border: 1px solid #f0f2f5;
        border-radius: 15px;
        padding: 20px;
        transition: all 0.3s;
    }

    .comment-card:hover {
        border-color: #3d5afe;
        box-shadow: 0 5px 15px rgba(61, 90, 254, 0.1);
    }

    /* Comment Header */
    .comment-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 15px;
    }

    .comment-book-info h4 {
        margin: 0 0 8px 0;
        color: #2c3e50;
        font-size: 16px;
    }

    .comment-date {
        margin: 0;
        color: #999;
        font-size: 13px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    /* Rating */
    .comment-rating {
        text-align: right;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .star-filled {
        color: #ffc107;
        font-size: 16px;
    }

    .star-empty {
        color: #ddd;
        font-size: 16px;
    }

    .rating-text {
        color: #3d5afe;
        font-weight: 600;
        font-size: 14px;
    }

    /* Comment Content */
    .comment-content {
        margin-bottom: 15px;
        line-height: 1.6;
        color: #555;
    }

    .comment-content p {
        margin: 0;
    }

    /* Actions */
    .comment-actions {
display: flex;
        gap: 10px;
        padding-top: 15px;
        border-top: 1px solid #f0f2f5;
    }

    .btn-edit,
    .btn-delete {
        padding: 8px 15px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .btn-edit {
        background: #e3f2fd;
        color: #3d5afe;
    }

    .btn-edit:hover {
        background: #3d5afe;
        color: white;
    }

    .btn-delete {
        background: #ffebee;
        color: #d32f2f;
    }

    .btn-delete:hover {
        background: #d32f2f;
        color: white;
    }

    /* Updated Info */
    .comment-updated {
        margin-top: 10px;
        padding-top: 10px;
        border-top: 1px solid #f0f2f5;
        color: #999;
        font-size: 12px;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #999;
    }

    .empty-state i {
        font-size: 64px;
        color: #ddd;
        margin-bottom: 20px;
    }

    .empty-state p {
        font-size: 16px;
        margin-bottom: 25px;
    }

    .btn-primary {
        display: inline-block;
        background: linear-gradient(135deg, #3d5afe, #5c6bc0);
        color: white;
        padding: 12px 30px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        transition: transform 0.2s;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
    }

    /* Pagination */
    .pagination-wrapper {
        margin-top: 30px;
        display: flex;
        justify-content: center;
    }

    .pagination a,
    .pagination span {
        padding: 8px 12px;
        margin: 0 4px;
        border-radius: 6px;
        border: 1px solid #ddd;
        text-decoration: none;
        color: #3d5afe;
    }

    .pagination span.active {
        background: #3d5afe;
        color: white;
    }

    @media (max-width: 768px) {
        .comment-header {
            flex-direction: column;
        }

        .comment-rating {
            margin-top: 10px;
            justify-content: flex-start;
        }

        .section-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }
    }
</style>

<script>
    function editComment(commentId, bookId) {
        // Sẽ hiển thị modal hoặc form sửa
        // Tạm thời redirect đến trang sách
        window.location.href = `/book/${bookId}#comment-form`;
    }
</script>
