<div wire:poll.2000ms>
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
                <p class="text-sm opacity-80">{{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM Y') }}</p>
                <p class="text-xl font-bold">{{ \Carbon\Carbon::now()->format('H:i:s') }} WIB</p>
            </div>
        </div>
    </nav>

    <main class="container mx-auto p-8">
        <div class="grid grid-cols-12 gap-8 lg:flex lg:items-stretch">

            <div class="col-span-12 lg:col-span-8 lg:flex-1 flex flex-col">
                <div
                    class="bg-white rounded-3xl shadow-xl overflow-hidden border border-slate-200 flex flex-col h-full">
                    <div class="bg-blue-600 p-4 text-center">
                        <h2 class="text-white text-xl font-semibold uppercase tracking-widest">Sedang Dipanggil</h2>
                    </div>

                    <div class="p-12 text-center flex-grow flex flex-col justify-center items-center">
                        <h3 class="text-slate-500 text-2xl font-medium mb-4">Nomor Antrian</h3>

                        @if ($currentQueue)
                            <div class="text-[10rem] md:text-[12rem] font-black text-blue-700 leading-none mb-8">
                                {{ $currentQueue->full_number }}
                            </div>
                            <div class="inline-block bg-yellow-400 px-8 py-4 rounded-2xl shadow-md">
                                <p class="text-blue-900 font-bold text-3xl">MENUJU LOKET
                                    {{ $currentQueue->counter_number }}</p>
                            </div>
                        @else
                            <div class="text-[8rem] font-black text-slate-300 leading-none mb-8">---</div>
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

            <div class="col-span-12 lg:col-span-4 space-y-4 lg:w-1/3">
                @foreach ($counters as $item)
                    @php
                        $bgColor = 'bg-white border-blue-500'; // Default
                        $textColor = 'text-slate-800';
                        $statusText = 'TERSEDIA';

                        if ($item['status'] == 'break') {
                            $bgColor = 'bg-orange-50 border-orange-500';
                            $statusText = 'ISTIRAHAT';
                        } elseif ($item['status'] == 'closed') {
                            $bgColor = 'bg-red-50 border-red-500';
                            $statusText = 'TUTUP';
                        } elseif ($item['status'] == 'busy' && $item['queue']) {
                            $bgColor = 'bg-yellow-50 border-yellow-400';
                            $statusText = $item['queue']->category->name; // Tampilkan nama layanan
                        }
                    @endphp

                    <div
                        class="p-6 rounded-2xl shadow-md border-l-8 {{ $bgColor }} flex justify-between items-center transition-all">
                        <div>
                            <p class="text-slate-500 font-bold text-sm">LOKET {{ $item['counter_number'] }}</p>

                            <p
                                class="text-sm font-semibold uppercase mt-1 {{ $item['status'] == 'break'
                                    ? 'text-orange-600'
                                    : ($item['status'] == 'closed'
                                        ? 'text-red-600'
                                        : 'text-blue-600') }}">
                                {{ $statusText }}
                            </p>
                        </div>

                        @if ($item['status'] == 'busy' && $item['queue'])
                            <div class="text-4xl font-black text-blue-700">
                                {{ $item['queue']->full_number }}
                            </div>
                        @else
                            <div class="text-3xl font-bold text-slate-300">
                                @if ($item['status'] == 'break')
                                    <span class="text-2xl">☕</span>
                                @elseif($item['status'] == 'closed')
                                    <span class="text-2xl">🔒</span>
                                @else
                                    ---
                                @endif
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </main>

    <footer class="fixed bottom-0 w-full bg-blue-900 text-white py-3 z-10">
        <div class="overflow-hidden whitespace-nowrap">
            <marquee behavior="scroll" direction="left" scrollamount="8" class="text-lg font-semibold">
                Selamat Datang di Layanan Terpadu • Harap menjaga ketertiban • Terima kasih atas kunjungan Anda •
                Selamat Datang di Layanan Terpadu • Harap menjaga ketertiban • Terima kasih atas kunjungan Anda •
                Selamat Datang di Layanan Terpadu • Harap menjaga ketertiban • Terima kasih atas kunjungan Anda •
            </marquee>
        </div>
    </footer>

    <script>
        document.addEventListener('livewire:initialized', () => {
            Livewire.on('play-audio', (event) => {
                // event adalah array, ambil parameter pertama (text)
                // Sintaks: event[0].text atau sesuaikan debug console jika struktur beda
                let textToSpeech = event.text;

                if ('speechSynthesis' in window) {
                    let utterance = new SpeechSynthesisUtterance(textToSpeech);
                    utterance.lang = 'id-ID'; // Bahasa Indonesia
                    utterance.rate = 0.9; // Kecepatan sedikit lambat agar jelas
                    utterance.pitch = 1;
                    window.speechSynthesis.speak(utterance);
                } else {
                    console.log("Browser tidak mendukung Text-to-Speech");
                }
            });
        });
    </script>
</div>
