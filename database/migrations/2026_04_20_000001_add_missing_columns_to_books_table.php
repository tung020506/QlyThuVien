<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * FIX: Bảng books bị thiếu các fields: code, publisher, published_year, category, available, status
     * Migration gốc (2026_04_02_104805) đã định nghĩa nhưng chưa được chạy đầy đủ
     * Thêm các fields bị thiếu vào bảng books
     */
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            // Thêm cột 'code' (mã sách) - unique
            if (!Schema::hasColumn('books', 'code')) {
                $table->string('code')->unique()->after('id')->nullable();
            }
            
            // Thêm cột 'publisher' (nhà xuất bản)
            if (!Schema::hasColumn('books', 'publisher')) {
                $table->string('publisher')->nullable()->after('author');
            }
            
            // Thêm cột 'published_year' (năm xuất bản)
            if (!Schema::hasColumn('books', 'published_year')) {
                $table->year('published_year')->nullable()->after('publisher');
            }
            
            // Thêm cột 'category' (danh mục)
            if (!Schema::hasColumn('books', 'category')) {
                $table->string('category')->nullable()->after('published_year');
            }
            
            // Thêm cột 'available' (số lượng có sẵn để bán)
            if (!Schema::hasColumn('books', 'available')) {
                $table->integer('available')->default(0)->after('quantity');
            }
            
            // Thêm cột 'status' (trạng thái: 0 = tắt, 1 = kích hoạt)
            if (!Schema::hasColumn('books', 'status')) {
                $table->boolean('status')->default(1)->after('cover_image');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            if (Schema::hasColumn('books', 'code')) {
                $table->dropColumn('code');
            }
            if (Schema::hasColumn('books', 'publisher')) {
                $table->dropColumn('publisher');
            }
            if (Schema::hasColumn('books', 'published_year')) {
                $table->dropColumn('published_year');
            }
            if (Schema::hasColumn('books', 'category')) {
                $table->dropColumn('category');
            }
            if (Schema::hasColumn('books', 'available')) {
                $table->dropColumn('available');
            }
            if (Schema::hasColumn('books', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};
