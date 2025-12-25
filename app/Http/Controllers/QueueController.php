<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Queue;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QueueController extends Controller
{
    // 1. Halaman Kiosk (Ambil Antrian)
    public function index()
    {
        // Kita ambil semua kategori untuk dijadikan tombol dinamis
        $categories = Category::all();
        return view('queue.kiosk', compact('categories'));
    }

    // 2. Proses Simpan Antrian Baru
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
        ]);

        $categoryId = $request->category_id;

        // Gunakan Transaction untuk mencegah duplikasi nomor saat request bersamaan
        $queue = DB::transaction(function () use ($categoryId) {
            // Cek nomor terakhir untuk kategori ini PADA HARI INI
            $today = Carbon::today();

            $lastQueue = Queue::where('category_id', $categoryId)
                ->whereDate('created_at', $today)
                ->lockForUpdate() // Kunci baris agar aman dari race condition
                ->orderBy('number', 'desc')
                ->first();

            // Jika ada antrian hari ini, nomor + 1. Jika tidak, mulai dari 1.
            $newNumber = $lastQueue ? $lastQueue->number + 1 : 1;

            // Simpan ke database
            return Queue::create([
                'category_id' => $categoryId,
                'number' => $newNumber,
                'status' => 'waiting',
                // counter_number kosong dulu, nanti diisi saat dipanggil teller
            ]);
        });

        // Redirect kembali dengan pesan sukses / data tiket untuk diprint
        return redirect()->back()->with('success', [
            'number' => $queue->full_number, // Menggunakan accessor dari Model Queue (misal A-001)
            'category' => $queue->category->name,
            'time' => $queue->created_at->format('H:i'),
            'waiting_count' => Queue::where('category_id', $categoryId)
                ->where('status', 'waiting')
                ->whereDate('created_at', Carbon::today())
                ->count() - 1 // Dikurang 1 (diri sendiri)
        ]);
    }

    // 3. Halaman Monitor
    public function monitor()
    {
        $today = Carbon::today();

        // Antrian yang baru saja dipanggil (untuk display utama) [cite: 120]
        $currentQueue = Queue::with('category')
            ->where('status', 'calling')
            ->whereDate('updated_at', $today)
            ->orderBy('updated_at', 'desc')
            ->first();

        // Membuat daftar loket 1-5 secara manual
        $loketList = [1, 2, 3, 4, 5];
        $counters = [];

        foreach ($loketList as $number) {
            // Cari antrian yang sedang dilayani (calling) di loket ini [cite: 121, 126]
            $activeQueue = Queue::with('category')
                ->where('counter_number', $number)
                ->where('status', 'calling')
                ->whereDate('updated_at', $today)
                ->first();

            $counters[] = [
                'counter_number' => $number,
                'queue' => $activeQueue // Akan bernilai null jika tidak ada antrian
            ];
        }
        $remaining = Queue::where('status', 'waiting')->whereDate('created_at', $today)->count();
        $totalToday = Queue::whereDate('created_at', $today)->count();

        return view('queue.monitor', compact('currentQueue', 'counters', 'remaining', 'totalToday'));
    }
}
