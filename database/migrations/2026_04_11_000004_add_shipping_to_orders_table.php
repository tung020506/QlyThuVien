<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                if (!Schema::hasColumn('orders', 'customer_name')) {
                    $table->string('customer_name')->nullable()->after('payment_method');
                }
                if (!Schema::hasColumn('orders', 'phone')) {
                    $table->string('phone')->nullable()->after('customer_name');
                }
                if (!Schema::hasColumn('orders', 'address')) {
                    $table->text('address')->nullable()->after('phone');
                }
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                if (Schema::hasColumn('orders', 'address')) {
                    $table->dropColumn('address');
                }
                if (Schema::hasColumn('orders', 'phone')) {
                    $table->dropColumn('phone');
                }
                if (Schema::hasColumn('orders', 'customer_name')) {
                    $table->dropColumn('customer_name');
                }
            });
        }
    }
};
