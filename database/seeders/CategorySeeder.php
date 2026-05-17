<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Khoa học',
                'description' => 'Sách về các lĩnh vực khoa học tự nhiên'
            ],
            [
                'name' => 'Tâm lý',
                'description' => 'Sách về tâm lý học và phát triển bản thân'
            ],
            [
                'name' => 'Văn học Việt Nam',
                'description' => 'Tác phẩm văn học của các tác giả Việt Nam'
            ],
            [
                'name' => 'Văn học nước ngoài',
                'description' => 'Sách dịch và tác phẩm văn học quốc tế'
            ],
            [
                'name' => 'Truyện tranh',
                'description' => 'Truyện tranh và manga'
            ],
            [
                'name' => 'Học tập',
                'description' => 'Sách tham khảo học tập các môn học'
            ],
            [
                'name' => 'Kinh tế',
                'description' => 'Sách về kinh tế, tài chính và quản lý'
            ],
            [
                'name' => 'Lịch sử',
                'description' => 'Sách về lịch sử và tiểu sử'
            ],
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'description' => $category['description'],
                'status' => true,
            ]);
        }
    }
}
