<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Ambil Antrian</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap"
        rel="stylesheet" />
</head>

<body class="bg-blue-600 min-h-screen flex items-center justify-center p-6">
    <div class="max-w-4xl w-full">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-black text-white mb-2">SELAMAT DATANG</h1>
            <p class="text-blue-100 text-xl">
                Silahkan pilih layanan untuk mengambil nomor antrian
            </p>
        </div>

        @if (session('new_ticket'))
            <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white p-8 rounded-2xl text-center max-w-sm w-full mx-4">
                    <h2 class="text-2xl font-bold text-slate-800 mb-2">Nomor Antrian Anda</h2>
                    <div class="text-6xl font-black text-blue-600 my-4">{{ session('new_ticket')['number'] }}</div>
                    <p class="text-slate-500 mb-6">
                        Layanan: {{ session('new_ticket')['category'] }}<br>
                        Sisa Antrian: {{ session('new_ticket')['waiting_count'] }} org
                    </p>
                    <button onclick="window.location.href='{{ route('queue.index') }}'"
                        class="bg-blue-600 text-white w-full py-3 rounded-xl font-bold hover:bg-blue-700">Tutup</button>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach ($categories as $category)
                <form action="{{ route('queue.store') }}" method="POST" class="h-full" onsubmit="return disableButton(this)">
                    @csrf
                    <input type="hidden" name="category_id" value="{{ $category->id }}">

                    <button type="submit"
                        class="w-full h-full bg-white hover:bg-yellow-50 transition-all p-8 rounded-3xl shadow-2xl border-b-8 border-yellow-400 group text-left relative overflow-hidden">
                        <div class="flex justify-between items-start mb-6">
                            <div
                                class="bg-blue-100 text-blue-700 w-16 h-16 rounded-2xl flex items-center justify-center text-3xl font-bold group-hover:scale-110 transition-transform">
                                {{ $category->code }}
                            </div>
                            <span class="text-slate-400 font-medium italic">Klik untuk ambil</span>
                        </div>
                        <h2 class="text-2xl font-bold text-slate-800 mb-2 uppercase">
                            {{ $category->name }}
                        </h2>
                        <p class="text-slate-500">
                            Antrian untuk layanan {{ $category->name }}
                        </p>
                        <!-- Loading Overlay -->
                        <div class="absolute inset-0 bg-gray-50 bg-opacity-90 flex items-center justify-center translate-y-full transition-transform duration-300 loading-overlay">
                            <div class="flex flex-col items-center">
                                <div class="animate-spin rounded-full h-10 w-10 border-b-2 border-blue-600 mb-2"></div>
                                <span class="text-blue-600 font-bold">Memproses...</span>
                            </div>
                        </div>
                    </button>
                </form>
            @endforeach
        </div>

        <div class="mt-12 text-center text-blue-200 text-sm italic">
            &copy; 2025 SmartQueue System - Professional Service
        </div>
    </div>

    <script>
        function disableButton(form) {
            const button = form.querySelector('button[type="submit"]');
            const overlay = button.querySelector('.loading-overlay');

            if (button.disabled) {
                return false;
            }

            // Disable button
            button.disabled = true;
            button.classList.add('cursor-not-allowed');

            // Show overlay
            overlay.classList.remove('translate-y-full');

            return true;
        }
    </script>
</body>

</html>
