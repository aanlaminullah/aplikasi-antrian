<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Queue;
use App\Models\Counter; // Import Model Counter
use Carbon\Carbon;

class TellerControl extends Component
{
    public $counterNumber = 1;
    public $counterStatus = 'closed'; // Variable untuk status aktif

    public function mount()
    {
        $this->counterNumber = request()->query('counter', 1);
        $this->refreshStatus();
    }

    // Ambil status terkini dari DB
    public function refreshStatus()
    {
        $c = Counter::where('counter_number', $this->counterNumber)->first();
        $this->counterStatus = $c ? $c->status : 'closed';
    }

    // Fungsi ganti status manual (Klik Tombol)
    public function setStatus($status)
    {
        Counter::where('counter_number', $this->counterNumber)
            ->update(['status' => $status]);
        $this->counterStatus = $status;
    }

    // Update dropdown ganti loket
    public function updatedCounterNumber()
    {
        $this->refreshStatus(); // Refresh status saat ganti loket
        return redirect()->route('teller.index', ['counter' => $this->counterNumber]);
    }

    public function callNext()
    {
        $today = Carbon::today();

        // 1. Selesaikan antrian lama
        Queue::where('counter_number', $this->counterNumber)
            ->where('status', 'calling')
            ->whereDate('created_at', $today)
            ->update(['status' => 'completed']);

        // 2. Cari antrian baru
        $nextQueue = Queue::where('status', 'waiting')
            ->whereDate('created_at', $today)
            ->orderBy('id', 'asc')
            ->first();

        if ($nextQueue) {
            $nextQueue->update([
                'status' => 'calling',
                'counter_number' => $this->counterNumber
            ]);

            // OTOMATIS: Set status loket jadi BUSY
            $this->setStatus('busy');

            session()->flash('success', 'Memanggil ' . $nextQueue->full_number);
        } else {
            // Jika tidak ada antrian, kembalikan ke OPEN
            $this->setStatus('open');
            session()->flash('error', 'Tidak ada antrian menunggu.');
        }
    }

    public function complete()
    {
        Queue::where('counter_number', $this->counterNumber)
            ->where('status', 'calling')
            ->whereDate('created_at', Carbon::today())
            ->update(['status' => 'completed']);

        // OTOMATIS: Set status loket jadi OPEN (Tersedia) setelah selesai
        $this->setStatus('open');

        session()->flash('success', 'Antrian diselesaikan.');
    }

    // ... (method recall tetap sama) ...
    public function recall()
    {
        $today = Carbon::today();
        $current = Queue::where('counter_number', $this->counterNumber)
            ->where('status', 'calling')
            ->whereDate('created_at', $today)
            ->first();

        if ($current) {
            $current->touch();
            // Pastikan status tetap busy
            $this->setStatus('busy');
            session()->flash('success', 'Memanggil ulang ' . $current->full_number);
        }
    }

    public function render()
    {
        // ... (Kode render sama seperti sebelumnya) ...
        $today = Carbon::today();

        $currentServing = Queue::with('category')
            ->where('counter_number', $this->counterNumber)
            ->where('status', 'calling')
            ->whereDate('created_at', $today)
            ->first();

        $waitingCount = Queue::where('status', 'waiting')
            ->whereDate('created_at', $today)
            ->count();

        $waitingList = Queue::with('category')
            ->where('status', 'waiting')
            ->whereDate('created_at', $today)
            ->orderBy('id', 'asc')
            ->take(5)
            ->get();

        return view('livewire.teller-control', compact('currentServing', 'waitingCount', 'waitingList'));
    }
}
