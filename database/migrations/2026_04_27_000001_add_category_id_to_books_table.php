<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCategoryIdToBooksTable extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            // Thêm cột category_id trước khi xóa cột category cũ
            $table->foreignId('category_id')->nullable()->after('category')->constrained('categories')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropForeignIdFor(\App\Models\Category::class);
            $table->dropColumn('category_id');
        });
    }
}
