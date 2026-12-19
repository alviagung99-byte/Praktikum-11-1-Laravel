<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('books') && ! Schema::hasColumn('books', 'cover')) {
            Schema::table('books', function (Blueprint $table) {
                $table->string('cover')->nullable()->after('stok');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('books', 'cover')) {
            Schema::table('books', function (Blueprint $table) {
                $table->dropColumn('cover');
            });
        }
    }
};
