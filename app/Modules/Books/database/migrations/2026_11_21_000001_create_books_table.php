<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('books')) {
            Schema::create('books', function (Blueprint $table) {
                $table->id();
                $table->string('judul');
                $table->string('penulis');
                $table->string('penerbit');
                $table->unsignedSmallInteger('tahun_terbit');
                $table->unsignedInteger('stok')->default(0);
                $table->timestamps();
            });

            return;
        }

        foreach ([
            'title' => 'judul',
            'author' => 'penulis',
            'publisher' => 'penerbit',
            'publication_year' => 'tahun_terbit',
            'stock' => 'stok',
        ] as $oldName => $newName) {
            if (Schema::hasColumn('books', $oldName) && ! Schema::hasColumn('books', $newName)) {
                Schema::table('books', fn (Blueprint $table) => $table->renameColumn($oldName, $newName));
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
