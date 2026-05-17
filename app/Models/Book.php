<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;
    // Use Eloquent timestamps (created_at / updated_at)

    protected $fillable = [
        // Use the foreign key `category_id` rather than the old string column `category`.
        // Removing the legacy `category` string from `$fillable` prevents accidental
        // mass-assignment into that column and ensures we work with the relationship.
        'title','author','publisher','published_year','category_id',
        'quantity','available','description','cover_image','status','code','price'
    ];

    protected $casts = [
        'price' => 'integer',
    ];

    // Nếu dữ liệu price được lưu ở dạng nghìn (ví dụ 20 => 20.000),
    // accessor này trả về giá thực tế bằng cách nhân 1000.
    public function getPriceAttribute($value)
    {
        if (is_null($value)) {
            return 0;
        }

        // Nếu giá đã lớn (>=1000) giữ nguyên, ngược lại nhân 1000
        return ($value >= 1000) ? $value : ($value * 1000);
    }
    /**
     * Mối quan hệ với Category - Một sách thuộc một danh mục
     */
    public function category()
    {
        // Defines the relation to Category. Access with $book->category to get
        // the Category model (or null). Prefer using `category_id` + this relation
        // instead of a plain string column.
        return $this->belongsTo(Category::class);
    }

    /**
     * Mối quan hệ với Comment - Một cuốn sách có nhiều bình luận
     */
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * Tính số sao trung bình của sách
     */
    public function getAverageRating()
    {
        // Calculate and return the average rating from related comments.
        // If there are no comments, this returns null and round(null,1) -> 0.
        $average = $this->comments()->avg('rating');
        return round($average, 1);
    }
}