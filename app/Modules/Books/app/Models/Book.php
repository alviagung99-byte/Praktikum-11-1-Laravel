<?php

namespace Modules\Books\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    protected $fillable = [
        'judul',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'stok',
        'cover',
    ];

    public function loans(): HasMany
    {
        return $this->hasMany(\Modules\Loans\Models\Loan::class);
    }
}
