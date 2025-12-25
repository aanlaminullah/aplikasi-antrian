<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Monitor Antrian</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap"
        rel="stylesheet" />
    <style>
        body {
            font-family: "Plus Jakarta Sans", sans-serif;
        }

        /* Animasi teks berjalan di footer */
        @keyframes marquee {
            0% {
                transform: translateX(100%);
            }

            100% {
                transform: translateX(-100%);
            }
        }

        .animate-marquee {
            animation: marquee 30s linear infinite;
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 flex flex-col min-h-screen">
    <nav class="bg-blue-700 p-6 text-white shadow-lg border-b-4 border-yellow-400">
        <div class="container mx-auto flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="bg-white p-2 rounded-lg">
                    <div class="w-8 h-8 bg-blue-700 rounded-full"></div>
                </div>
                <h1 class="text-2xl font-extrabold tracking-tight">
                    SMART<span class="text-yellow-400">QUEUE</span>
                </h1>
            </div>
            <div class="text-right">
                <p class="text-sm opacity-80">Kamis, 25 Desember 2025</p>
                <p class="text-xl font-bold">14:20:05 WIB</p>
            </div>
        </div>
    </nav>

    <main class="container mx-auto p-8 flex-grow">
        <div class="grid grid-cols-12 gap-8 lg:flex lg:items-stretch">

            <div class="col-span-12 lg:col-span-8 lg:flex-1 flex flex-col">
                <div
                    class="bg-white rounded-3xl shadow-xl overflow-hidden border border-slate-200 flex flex-col h-full">
                    <div class="bg-blue-600 p-4 text-center">
                        <h2 class="text-white text-xl font-semibold uppercase tracking-widest">
                            Sedang Dipanggil
                        </h2>
                    </div>

                    <div class="p-12 text-center flex-grow flex flex-col justify-center items-center">
                        <h3 class="text-slate-500 text-2xl font-medium mb-4">
                            Nomor Antrian
                        </h3>

                        @if ($currentQueue)
                            <div class="text-[12rem] font-black text-blue-700 leading-none mb-8">
                                {{ $currentQueue->full_number }}
                            </div>
                            <div class="inline-block bg-yellow-400 px-8 py-4 rounded-2xl shadow-md">
                                <p class="text-blue-900 font-bold text-3xl">MENUJU LOKET
                                    {{ $currentQueue->counter_number }}</p>
                            </div>
                        @else
                            <div class="text-[8rem] font-black text-slate-300 leading-none mb-8">
                                ---
                            </div>
                            <p class="text-slate-400 text-xl">Belum ada panggilan</p>
                        @endif
                    </div>

                    <div class="bg-slate-100 p-6 flex justify-around border-t border-slate-200">
                        <div class="text-center">
                            <p class="text-slate-500 text-sm">Sisa Antrian</p>
                            <p class="text-2xl font-bold text-blue-600">{{ $remaining }} Orang</p>
                        </div>
                        <div class="text-center border-x border-slate-300 px-12">
                            <p class="text-slate-500 text-sm">Total Hari Ini</p>
                            <p class="text-2xl font-bold text-blue-600">{{ $totalToday }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-span-12 lg:col-span-4 space-y-6 lg:w-1/3">
                @foreach ($counters as $item)
                    <div
                        class="bg-white p-6 rounded-2xl shadow-md border-l-8 {{ $item['queue'] ? 'border-yellow-400 bg-yellow-50' : 'border-blue-500' }} flex justify-between items-center">
                        <div>
                            <p class="text-slate-500 font-semibold">LOKET {{ $item['counter_number'] }}</p>
                            <p class="text-sm text-slate-400">
                                {{ $item['queue'] ? $item['queue']->category->name : 'Istirahat' }}</p>
                        </div>
                        <div class="text-4xl font-black {{ $item['queue'] ? 'text-blue-600' : 'text-slate-300' }}">
                            {{ $item['queue'] ? $item['queue']->full_number : '---' }}
                        </div>
                    </div>
                @endforeach

                {{-- <div
                    class="bg-black aspect-video rounded-2xl shadow-lg overflow-hidden border-4 border-white relative z-0">
                </div> --}}
            </div>
        </div>
    </main>

    <footer class="fixed bottom-0 w-full bg-blue-900 text-white py-3 z-10">
        <div class="overflow-hidden whitespace-nowrap">
            <p class="inline-block animate-marquee text-lg">
                Selamat Datang di Layanan Terpadu • Harap menjaga jarak aman dan
                gunakan masker • Utamakan antrian bagi lansia dan ibu hamil • Terima
                kasih atas kunjungan Anda.
            </p>
        </div>
    </footer>
</body>

</html>
