<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        // Seed only the columns that exist in the current `books` table
        $books = [
            ['title'=>'Laravel cơ bản','author'=>'Nguyễn Văn A','code'=>'B001','price'=>200000,'available'=>10,'description'=>'Học Laravel cơ bản'],
            ['title'=>'PHP nâng cao','author'=>'Trần Thị B','code'=>'B002','price'=>180000,'available'=>8,'description'=>'PHP nâng cao cho web'],
            ['title'=>'MySQL căn bản','author'=>'Lê Văn C','code'=>'B003','price'=>150000,'available'=>12,'description'=>'Học MySQL từ đầu'],
            ['title'=>'JavaScript cho web','author'=>'Phạm Thị D','code'=>'B004','price'=>170000,'available'=>15,'description'=>'JS cơ bản đến nâng cao'],
            ['title'=>'HTML & CSS','author'=>'Nguyễn Văn E','code'=>'B005','price'=>120000,'available'=>20,'description'=>'HTML & CSS cơ bản'],
        ];

        foreach ($books as $b) {
            Book::create($b);
        }
    }
}