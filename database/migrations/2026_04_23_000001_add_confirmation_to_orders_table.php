<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Trạng thái xác nhận: pending, confirmed, shipped, delivered, cancelled
            $table->string('confirmation_status')->default('pending')->after('status');
            
            // Thời gian xác nhận và gửi hàng
            $table->timestamp('confirmed_at')->nullable()->after('confirmation_status');
            $table->timestamp('shipped_at')->nullable()->after('confirmed_at');
            
            // Dùng để theo dõi xem đơn hàng có thể hủy hay không
            $table->boolean('is_shipped')->default(false)->after('shipped_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['confirmation_status', 'confirmed_at', 'shipped_at', 'is_shipped']);
        });
    }
};
