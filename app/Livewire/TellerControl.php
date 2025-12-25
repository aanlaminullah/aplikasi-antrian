<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Queue;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TellerControl extends Component
{
    public $counterNumber = 1; // Default Loket 1

    // Mengambil parameter dari URL (query string ?counter=2)
    public function mount()
    {
        $this->counterNumber = request()->query('counter', 1);
    }

    // Aksi: Panggil Antrian Berikutnya
    public function callNext()
    {
        $today = Carbon::today();

        // 1. Selesaikan antrian sebelumnya di loket ini
        Queue::where('counter_number', $this->counterNumber)
            ->where('status', 'calling')
            ->whereDate('created_at', $today)
            ->update(['status' => 'completed']);

        // 2. Cari antrian waiting berikutnya (FIFO)
        $nextQueue = Queue::where('status', 'waiting')
            ->whereDate('created_at', $today)
            ->orderBy('id', 'asc')
            ->first();

        if ($nextQueue) {
            $nextQueue->update([
                'status' => 'calling',
                'counter_number' => $this->counterNumber
            ]);

            // Opsional: Kirim notifikasi flash message (tetap di halaman yang sama)
            session()->flash('success', 'Memanggil ' . $nextQueue->full_number);
        } else {
            session()->flash('error', 'Tidak ada antrian menunggu.');
        }
    }

    // Aksi: Selesaikan Antrian (Tanpa panggil baru)
    public function complete()
    {
        Queue::where('counter_number', $this->counterNumber)
            ->where('status', 'calling')
            ->whereDate('created_at', Carbon::today())
            ->update(['status' => 'completed']);

        session()->flash('success', 'Antrian diselesaikan.');
    }

    // Aksi: Panggil Ulang (Trigger suara lagi di monitor)
    public function recall()
    {
        // Fitur tambahan: Ubah updated_at agar Monitor mendeteksi perubahan "waktu" 
        // dan memicu ulang suara jika logikanya memantau timestamp, 
        // atau cukup biarkan status calling. 
        // Untuk logic MonitorDisplay di atas yang memantau ID, 
        // kita bisa men-tweak sedikit di Monitor atau membiarkan tombol ini
        // hanya untuk refresh status di DB.

        $today = Carbon::today();
        $current = Queue::where('counter_number', $this->counterNumber)
            ->where('status', 'calling')
            ->whereDate('created_at', $today)
            ->first();

        if ($current) {
            $current->touch(); // Update timestamp updated_at
            session()->flash('success', 'Memanggil ulang ' . $current->full_number);
        }
    }

    // Aksi: Ganti Loket (Dropdown)
    public function updatedCounterNumber()
    {
        // Redirect agar URL berubah (opsional, tapi bagus untuk bookmark)
        return redirect()->route('teller.index', ['counter' => $this->counterNumber]);
    }

    public function render()
    {
        $today = Carbon::today();

        // Data yang sedang dilayani
        $currentServing = Queue::with('category')
            ->where('counter_number', $this->counterNumber)
            ->where('status', 'calling')
            ->whereDate('created_at', $today)
            ->first();

        // Sisa antrian
        $waitingCount = Queue::where('status', 'waiting')
            ->whereDate('created_at', $today)
            ->count();

        // List Waiting
        $waitingList = Queue::with('category')
            ->where('status', 'waiting')
            ->whereDate('created_at', $today)
            ->orderBy('id', 'asc')
            ->take(5)
            ->get();

        return view('livewire.teller-control', compact('currentServing', 'waitingCount', 'waitingList'));
    }
}
