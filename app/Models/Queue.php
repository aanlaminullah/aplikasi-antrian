<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Queue extends Model
{
    protected $fillable = ['category_id', 'number', 'status', 'counter_number'];

    // Relasi ke kategori
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Accessor: Membuat nomor antrian cantik (Contoh: A-001)
    protected function fullNumber(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->category->code . '-' . str_pad($this->number, 3, '0', STR_PAD_LEFT),
        );
    }
}
