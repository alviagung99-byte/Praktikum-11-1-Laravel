<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('loans')) {
            return;
        }

        // Add book_id FK if not exists
        if (! Schema::hasColumn('loans', 'book_id')) {
            Schema::table('loans', function (Blueprint $table) {
                $table->foreignId('book_id')->nullable()->constrained()->cascadeOnDelete()->after('user_id');
            });
        }

        // Drop old text columns if they exist
        Schema::table('loans', function (Blueprint $table) {
            $cols = [];
            if (Schema::hasColumn('loans', 'nama_peminjam')) {
                $cols[] = 'nama_peminjam';
            }
            if (Schema::hasColumn('loans', 'judul_buku')) {
                $cols[] = 'judul_buku';
            }
            if (count($cols)) {
                $table->dropColumn($cols);
            }
        });

        // book_id tetap nullable agar kompatibel dengan data lama yang mungkin ada;
        // constraint NOT NULL bisa diterapkan manual setelah data dibersihkan.
    }

    public function down(): void
    {
        if (! Schema::hasTable('loans')) {
            return;
        }

        // Restore text columns
        if (! Schema::hasColumn('loans', 'nama_peminjam')) {
            Schema::table('loans', function (Blueprint $table) {
                $table->string('nama_peminjam')->after('user_id');
                $table->string('judul_buku')->after('nama_peminjam');
            });
        }

        // Drop book_id FK
        if (Schema::hasColumn('loans', 'book_id')) {
            Schema::table('loans', function (Blueprint $table) {
                $table->dropForeign(['book_id']);
                $table->dropColumn('book_id');
            });
        }
    }
};
