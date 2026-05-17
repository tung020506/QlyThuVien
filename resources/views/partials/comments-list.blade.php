<!-- Hiển thị bình luận của sách -->
<section class="book-comments-section">
    <div class="section-header">
        <h3 class="section-title">
            <i class="fas fa-star"></i> Đánh giá & Bình luận
        </h3>
        <span class="total-comments">{{ $book->comments()->count() }} bình luận</span>
    </div>

    <!-- Rating Summary -->
    <div class="rating-summary">
        <div class="average-rating">
            <div class="rating-number">{{ $book->getAverageRating() }}</div>
            <div class="rating-stars">
                @for ($i = 1; $i <= 5; $i++)
                    @if ($i <= round($book->getAverageRating()))
                        <i class="fas fa-star star-filled"></i>
                    @else
                        <i class="fas fa-star star-empty"></i>
                    @endif
                @endfor
            </div>
            <div class="rating-count">{{ $book->comments()->count() }} đánh giá</div>
        </div>
    </div>

    @if ($book->comments()->count() > 0)
        <div class="comments-container">
            @foreach ($book->comments()->latest()->take(5) as $comment)
                <div class="comment-item">
                    <div class="comment-user-info">
                        <h5 class="user-name">{{ $comment->user->name }}</h5>
                        <div class="user-rating">
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= $comment->rating)
                                    <i class="fas fa-star"></i>
                                @else
                                    <i class="fas fa-star empty"></i>
                                @endif
                            @endfor
                            <span class="rating-value">{{ $comment->rating }}/5</span>
                        </div>
                    </div>

                    <div class="comment-text">
                        <p>{{ Str::limit($comment->content, 200) }}</p>
                    </div>

                    <div class="comment-meta">
                        <small>{{ $comment->created_at->diffForHumans() }}</small>
                    </div>
                </div>
            @endforeach

            @if ($book->comments()->count() > 5)
                <div class="view-all">
                    <a href="{{ route('book.detail', $book->id) }}#all-comments" class="link">
                        Xem tất cả {{ $book->comments()->count() }} bình luận
                    </a>
                </div>
            @endif
        </div>
    @else
        <div class="no-comments">
            <p>Chưa có bình luận nào. Hãy là người đầu tiên bình luận!</p>
        </div>
    @endif
</section>

<style>
    .book-comments-section {
        background: #fff;
        padding: 25px;
        border-radius: 15px;
        margin-top: 30px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .section-header {
        display: flex;
justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f0f2f5;
    }

    .section-title {
        font-size: 18px;
        font-weight: 700;
        color: #3d5afe;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .total-comments {
        background: #f0f2f5;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 13px;
        color: #666;
    }

    /* Rating Summary */
    .rating-summary {
        background: linear-gradient(135deg, #3d5afe 0%, #5c6bc0 100%);
        padding: 25px;
        border-radius: 12px;
        margin-bottom: 25px;
        color: white;
    }

    .average-rating {
        text-align: center;
    }

    .rating-number {
        font-size: 48px;
        font-weight: 700;
        line-height: 1;
    }

    .rating-stars {
        margin: 10px 0;
        letter-spacing: 5px;
    }

    .rating-stars i {
        font-size: 18px;
        color: #ffc107;
    }

    .rating-count {
        font-size: 14px;
        opacity: 0.9;
    }

    /* Comments Container */
    .comments-container {
        display: grid;
        gap: 15px;
    }

    .comment-item {
        border: 1px solid #f0f2f5;
        border-radius: 12px;
        padding: 18px;
        transition: all 0.3s;
    }

    .comment-item:hover {
        border-color: #ddd;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
    }

    .comment-user-info {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 12px;
    }

    .user-name {
        margin: 0;
        font-size: 14px;
        font-weight: 600;
        color: #2c3e50;
    }

    .user-rating {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
    }

    .user-rating i {
        font-size: 13px;
        color: #ffc107;
    }

    .user-rating i.empty {
        color: #ddd;
    }

    .rating-value {
        color: #3d5afe;
        font-weight: 600;
    }

    .comment-text p {
        margin: 0 0 10px 0;
        color: #555;
        line-height: 1.5;
        font-size: 14px;
    }

    .comment-meta {
        color: #999;
        font-size: 12px;
    }

    /* View All */
    .view-all {
        text-align: center;
        padding-top: 15px;
        border-top: 1px solid #f0f2f5;
    }

    .link {
        color: #3d5afe;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.2s;
    }

    .link:hover {
        color: #5c6bc0;
        text-decoration: underline;
    }

    /* No Comments */
    .no-comments {
        text-align: center;
        padding: 30px;
        color: #999;
    }
</style>
