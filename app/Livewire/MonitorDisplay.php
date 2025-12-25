<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Queue;
use Carbon\Carbon;

class MonitorDisplay extends Component
{
    public $lastCalledId = null; // Menyimpan ID antrian terakhir yang dipanggil

    public function render()
    {
        $today = Carbon::today();

        // 1. Ambil antrian yang sedang dipanggil (display utama)
        $currentQueue = Queue::with('category')
            ->where('status', 'calling')
            ->whereDate('updated_at', $today)
            ->orderBy('updated_at', 'desc')
            ->first();

        // 2. Logika Trigger Audio (Hanya jika ID berubah)
        if ($currentQueue && $currentQueue->id !== $this->lastCalledId) {
            $this->lastCalledId = $currentQueue->id;

            // Dispatch event ke Browser untuk Text-to-Speech
            $this->dispatch(
                'play-audio',
                text: "Nomor antrian, " . $currentQueue->full_number . ", silakan menuju loket " . $currentQueue->counter_number
            );
        }

        // 3. Data Loket 1-5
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
