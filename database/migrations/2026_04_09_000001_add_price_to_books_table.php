<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('books')) {
            return;
        }

        if (!Schema::hasColumn('books', 'price')) {
            Schema::table('books', function (Blueprint $table) {
                $table->integer('price')->default(0)->after('available');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('books', 'price')) {
            Schema::table('books', function (Blueprint $table) {
                $table->dropColumn('price');
            });
        }
    }
};
