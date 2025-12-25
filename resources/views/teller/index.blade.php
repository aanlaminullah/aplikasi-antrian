<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Petugas - Loket {{ $counterNumber }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap"
        rel="stylesheet" />
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-100 min-h-screen">

    <nav class="bg-white border-b border-slate-200 px-6 py-4 flex justify-between items-center shadow-sm">
        <div class="flex items-center gap-3">
            <div class="bg-blue-600 text-white p-2 rounded-lg font-bold">SQ</div>
            <h1 class="text-xl font-bold text-slate-700">Panel Petugas</h1>
        </div>

        <form action="{{ route('teller.index') }}" method="GET" class="flex items-center gap-2">
            <label class="text-sm font-semibold text-slate-500">Posisi:</label>
            <select name="counter" onchange="this.form.submit()"
                class="bg-slate-50 border border-slate-300 rounded-lg px-3 py-1 text-sm font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                @foreach ([1, 2, 3, 4, 5] as $n)
                    <option value="{{ $n }}" {{ $counterNumber == $n ? 'selected' : '' }}>LOKET
                        0{{ $n }}</option>
                @endforeach
            </select>
        </form>
    </nav>

    <main class="container mx-auto p-6 grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2 space-y-6">

            <div class="bg-white rounded-3xl shadow-lg border border-slate-200 overflow-hidden relative">
                <div class="bg-blue-600 px-6 py-3 flex justify-between items-center">
                    <h2 class="text-white font-bold uppercase tracking-wider">Sedang Dilayani</h2>
                    <span class="bg-blue-500 text-white text-xs px-2 py-1 rounded">LOKET {{ $counterNumber }}</span>
                </div>

                <div class="p-10 text-center relative z-10">
                    @if ($currentServing)
                        <p class="text-slate-400 text-lg mb-2 uppercase tracking-widest">
                            {{ $currentServing->category->name }}</p>
                        <div class="text-[8rem] font-black text-slate-800 leading-none mb-4">
                            {{ $currentServing->full_number }}
                        </div>
                        <div class="inline-block bg-green-100 text-green-700 px-4 py-2 rounded-full font-bold text-sm">
                            Status: Aktif Memanggil
                        </div>
                    @else
                        <div class="py-12">
                            <div class="text-6xl text-slate-200 font-black mb-4">--</div>
                            <p class="text-slate-400 text-xl">Loket Kosong / Istirahat</p>
                        </div>
                    @endif
                </div>

                <div class="bg-slate-50 px-8 py-6 border-t border-slate-100 grid grid-cols-2 gap-4">
                    <form action="{{ route('teller.complete') }}" method="POST">
                        @csrf
                        <input type="hidden" name="counter" value="{{ $counterNumber }}">
                        <button type="submit" {{ !$currentServing ? 'disabled' : '' }}
                            class="w-full bg-slate-200 hover:bg-slate-300 text-slate-600 py-4 rounded-xl font-bold text-lg transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                            Selesai Saja
                        </button>
                    </form>

                    <form action="{{ route('teller.call') }}" method="POST">
                        @csrf
                        <input type="hidden" name="counter" value="{{ $counterNumber }}">
                        <button type="submit" {{ $waitingCount == 0 ? 'disabled' : '' }}
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-xl font-bold text-lg shadow-lg shadow-blue-200 transition-all flex items-center justify-center gap-2 disabled:bg-slate-300 disabled:shadow-none disabled:cursor-not-allowed">
                            <span>Panggil Berikutnya</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 5l7 7-7 7M5 5l7 7-7 7" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>

            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg shadow-sm"
                    role="alert">
                    <p class="font-bold">Berhasil</p>
                    <p>{{ session('success') }}</p>
                </div>
            @endif
            @if (session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg shadow-sm" role="alert">
                    <p class="font-bold">Info</p>
                    <p>{{ session('error') }}</p>
                </div>
            @endif

        </div>

        <div class="space-y-6">

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
                <h3 class="text-slate-500 font-semibold mb-1">Sisa Antrian Menunggu</h3>
                <div class="flex items-end gap-2">
                    <span class="text-4xl font-black text-blue-600">{{ $waitingCount }}</span>
                    <span class="text-slate-400 mb-1">Orang</span>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="bg-slate-50 px-6 py-3 border-b border-slate-200">
                    <h3 class="font-bold text-slate-700">Akan Datang (Waiting List)</h3>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse($waitingList as $q)
                        <div class="px-6 py-4 flex justify-between items-center hover:bg-slate-50">
                            <div>
                                <span
                                    class="text-xs font-bold bg-blue-100 text-blue-600 px-2 py-1 rounded uppercase">{{ $q->category->code }}</span>
                                <span class="ml-2 font-bold text-slate-700">{{ $q->full_number }}</span>
                            </div>
                            <span class="text-xs text-slate-400">{{ $q->created_at->format('H:i') }}</span>
                        </div>
                    @empty
                        <div class="p-6 text-center text-slate-400 text-sm italic">
                            Tidak ada antrian menunggu.
                        </div>
                    @endforelse
                </div>
                @if ($waitingCount > 5)
                    <div class="p-3 text-center bg-slate-50 text-xs text-slate-500 border-t border-slate-200">
                        + {{ $waitingCount - 5 }} antrian lainnya
                    </div>
                @endif
            </div>

        </div>
    </main>

</body>

</html>
