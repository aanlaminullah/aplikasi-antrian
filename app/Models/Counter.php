<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Counter extends Model
{
    use HasFactory;

    /**
     * Field yang boleh diisi secara massal (Mass Assignment).
     */
    protected $fillable = [
        'counter_number',
        'status', // Nilai: 'open', 'busy', 'break', 'closed'
    ];

    public function currentQueue()
    {
        // Kita relasikan berdasarkan nomor loket
        return $this->hasOne(Queue::class, 'counter_number', 'counter_number')
            ->where('status', 'calling')
            ->latest('updated_at'); // Ambil yang paling baru diupdate
    }
}
