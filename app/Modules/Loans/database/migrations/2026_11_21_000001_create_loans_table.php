<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('loans')) {
            Schema::create('loans', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('nama_peminjam');
                $table->string('judul_buku');
                $table->date('tanggal_pinjam');
                $table->date('tanggal_kembali')->nullable();
                $table->enum('status', ['Dipinjam', 'Dikembalikan'])->default('Dipinjam');
                $table->string('bukti')->nullable();
                $table->timestamps();
            });

            return;
        }

        foreach ([
            'borrower_name' => 'nama_peminjam',
            'book_title' => 'judul_buku',
            'loan_date' => 'tanggal_pinjam',
            'return_date' => 'tanggal_kembali',
            'attachment_path' => 'bukti',
        ] as $oldName => $newName) {
            if (Schema::hasColumn('loans', $oldName) && ! Schema::hasColumn('loans', $newName)) {
                Schema::table('loans', fn (Blueprint $table) => $table->renameColumn($oldName, $newName));
            }
        }

        if (! Schema::hasColumn('loans', 'user_id')) {
            $hasLoans = DB::table('loans')->exists();
            $userId = DB::table('users')->where('role', 'admin')->value('id')
                ?? DB::table('users')->value('id');

            if ($hasLoans && ! $userId) {
                throw new RuntimeException('Create at least one user before migrating existing loans.');
            }

            Schema::table('loans', function (Blueprint $table) {
                $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            });

            if ($hasLoans) {
                DB::table('loans')->whereNull('user_id')->update(['user_id' => $userId]);
                Schema::table('loans', function (Blueprint $table) {
                    $table->unsignedBigInteger('user_id')->nullable(false)->change();
                });
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
