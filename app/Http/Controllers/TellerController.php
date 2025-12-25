<?php

namespace App\Http\Controllers;

use App\Models\Queue;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TellerController extends Controller
{
    /**
     * Menampilkan Dashboard Teller
     */
    public function index(Request $request)
    {
        // Default Loket 1 jika tidak ada parameter, bisa diganti via dropdown di UI
        $counterNumber = $request->query('counter', 1);
        $today = Carbon::today();

        // 1. Cek apakah Loket ini sedang melayani seseorang (status: calling)
        $currentServing = Queue::with('category')
            ->where('counter_number', $counterNumber)
            ->where('status', 'calling')
            ->whereDate('created_at', $today)
            ->first();

        // 2. Hitung sisa antrian yang masih 'waiting' (Global / Semua Kategori)
        // Logic: FIFO (First In First Out)
        $waitingCount = Queue::where('status', 'waiting')
            ->whereDate('created_at', $today)
            ->count();

        // 3. Ambil daftar antrian waiting untuk preview (opsional)
        $waitingList = Queue::with('category')
            ->where('status', 'waiting')
            ->whereDate('created_at', $today)
            ->orderBy('id', 'asc')
            ->take(5)
            ->get();

        return view('teller.index', compact('counterNumber', 'currentServing', 'waitingCount', 'waitingList'));
    }

    /**
     * Panggil Antrian Berikutnya
     */
    public function callNext(Request $request)
    {
        $counterNumber = $request->counter;
        $today = Carbon::today();

        // A. Selesaikan antrian sebelumnya (jika ada yang masih status calling di loket ini)
        Queue::where('counter_number', $counterNumber)
            ->where('status', 'calling')
            ->whereDate('created_at', $today)
            ->update(['status' => 'completed']);

        // B. Ambil antrian berikutnya yang statusnya 'waiting'
        // Prioritas berdasarkan ID (siapa cepat dia dapat)
        $nextQueue = Queue::where('status', 'waiting')
            ->whereDate('created_at', $today)
            ->orderBy('id', 'asc')
            ->first();

        if ($nextQueue) {
            // Update status menjadi calling dan set nomor loket
            $nextQueue->update([
                'status' => 'calling',
                'counter_number' => $counterNumber
            ]);

            return redirect()->route('teller.index', ['counter' => $counterNumber])
                ->with('success', 'Memanggil antrian ' . $nextQueue->full_number);
        }

        return redirect()->route('teller.index', ['counter' => $counterNumber])
            ->with('error', 'Tidak ada antrian menunggu.');
    }

    /**
     * Selesaikan Antrian Saat Ini (Tanpa memanggil baru)
     */
    public function complete(Request $request)
    {
        $counterNumber = $request->counter;

        Queue::where('counter_number', $counterNumber)
            ->where('status', 'calling')
            ->whereDate('created_at', Carbon::today())
            ->update(['status' => 'completed']);

        return redirect()->route('teller.index', ['counter' => $counterNumber])
            ->with('success', 'Antrian diselesaikan.');
    }
}
