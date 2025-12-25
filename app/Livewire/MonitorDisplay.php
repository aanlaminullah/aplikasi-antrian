<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Queue;
use Carbon\Carbon;

class MonitorDisplay extends Component
{
    // Kita ganti pelacakan ID dengan pelacakan TIMESTAMP (Waktu)
    // Ini menyimpan string waktu terakhir kali audio berbunyi (contoh: "2025-12-25 10:00:00")
    public $lastAudioTimestamp = null;

    public function render()
    {
        $today = Carbon::today();

        // 1. Ambil antrian status 'calling' yang paling update (Sorting DESC berdasarkan waktu update)
        // Ini akan mengambil A001 jika A002 sudah di-complete.
        $currentQueue = Queue::with('category')
            ->where('status', 'calling')
            ->whereDate('updated_at', $today)
            ->orderBy('updated_at', 'desc')
            ->first();

        // 2. Logika Audio Pintar
        if ($currentQueue) {
            // Ambil timestamp antrian yang didapat dari DB
            $queueTimestamp = $currentQueue->updated_at->toDateTimeString();

            // Cek: Apakah timestamp antrian ini LEBIH BARU dari audio terakhir yang kita mainkan?
            // Jika $this->lastAudioTimestamp masih null, anggap ini baru.
            if ($this->lastAudioTimestamp === null || $queueTimestamp > $this->lastAudioTimestamp) {

                // Simpan timestamp ini agar tidak bunyi lagi di polling berikutnya
                $this->lastAudioTimestamp = $queueTimestamp;

                // Mainkan Suara
                $this->dispatch(
                    'play-audio',
                    text: "Nomor antrian, " . $currentQueue->full_number . ", silakan menuju loket " . $currentQueue->counter_number
                );
            }
        }

        // 3. Data List Loket 1-5 (Tetap sama)
        $counters = [];
        for ($i = 1; $i <= 5; $i++) {
            $counters[] = [
                'counter_number' => $i,
                'queue' => Queue::with('category')
                    ->where('counter_number', $i)
                    ->where('status', 'calling')
                    ->whereDate('updated_at', $today)
                    ->first()
            ];
        }

        // 4. Statistik
        $remaining = Queue::where('status', 'waiting')->whereDate('created_at', $today)->count();
        $totalToday = Queue::whereDate('created_at', $today)->count();

        return view('livewire.monitor-display', compact('currentQueue', 'counters', 'remaining', 'totalToday'));
    }
}
