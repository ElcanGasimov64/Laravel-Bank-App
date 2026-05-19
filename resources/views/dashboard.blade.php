<x-app-layout>
   <!-- REJİMLƏRİ MƏCBURİ İDARƏ EDƏN CSS -->
    <style>
        /* Gecə rejimi aktiv olduqda tətbiq ediləcək rənglər */
        html.dark-mode body,
        html.dark-mode div.min-h-screen {
            background-color: #111827 !important; 
        }
        
        html.dark-mode nav, 
        html.dark-mode header, 
        html.dark-mode .bg-white {
            background-color: #1f2937 !important; 
            color: #f3f4f6 !important;
            border-color: #374151 !important;
        }

        /* Cədvəlin inadkar ağappaq qalan başlıq fonunu və yazılarını düzəldirik */
        html.dark-mode thead tr,
        html.dark-mode .bg-gray-100 {
            background-color: #374151 !important;
        }

        /* Başlıqlar və yazılar üçün tam aydınlıq */
        html.dark-mode h2,
        html.dark-mode h3,
        html.dark-mode label,
        html.dark-mode th,
        html.dark-mode td,
        html.dark-mode .text-gray-500,
        html.dark-mode .text-gray-600,
        html.dark-mode .text-gray-700,
        html.dark-mode .text-gray-800 {
            color: #f3f4f6 !important;
        }

        html.dark-mode nav button, 
        html.dark-mode nav div, 
        html.dark-mode nav a {
            color: #e5e7eb !important;
        }

        html.dark-mode input {
            background-color: #374151 !important;
            color: #ffffff !important;
            border-color: #4b5563 !important;
        }

        /* Cədvəl sətirlərinin Gecə modunda xətləri və hover effekti */
        html.dark-mode tr.border-b {
            border-color: #374151 !important;
        }
        html.dark-mode tr:hover {
            background-color: #2d3748 !important;
        }

        /* Mədaxil və Məxaric statuslarının Gecə modunda parlaması */
        html.dark-mode .text-green-600 {
            color: #4ade80 !important;
        }
        html.dark-mode .text-red-600 {
            color: #f87171 !important;
        }
        html.dark-mode .text-orange-600 {
            color: #fb923c !important;
        }
        html.dark-mode .text-blue-600 {
            color: #60a5fa !important;
        }

        /* Gündüz rejimi üçün keçid yumşaqlığı */
        body, nav, header, div, input, tr, td, thead {
            transition: background-color 0.2s ease, color 0.2s ease, border-color 0.2s ease;
        }
    </style>

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('İstifadəçi Bank Paneli') }}
            </h2>
            
            <!-- REJİM DƏYİŞMƏ DÜYMƏSİ -->
            <button id="theme-toggle" type="button" class="text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-4 focus:ring-gray-200 rounded-lg text-sm p-2.5 border border-gray-200 bg-white shadow-sm transition">
                <span id="theme-toggle-dark-icon" class="hidden">🌙 Dark Mode</span>
                <span id="theme-toggle-light-icon" class="hidden">☀️ Light Mode</span>
            </button>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Uğurlu və ya Uğursuz Mesajlar -->
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg font-semibold shadow-sm">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg font-semibold shadow-sm">
                    {{ session('error') }}
                </div>
            @endif

            <!-- ÜST HİSSƏ: BANK KARTI VƏ FORMALAR -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <!-- VİZUAL BANK KARTI -->
                <div class="bg-gradient-to-r from-blue-600 to-indigo-700 overflow-hidden shadow-xl sm:rounded-lg p-6 text-white flex flex-col justify-between min-h-[180px]">
                    <div>
                        <div class="text-sm font-semibold opacity-75 uppercase tracking-wider">SİZİN CARİ BALANSINIZ</div>
                        <div class="text-3xl font-bold my-2">{{ number_format(Auth::user()->wallet->balance, 2) }} AZN</div>
                    </div>
                    <div class="text-xs opacity-75 mt-4 font-mono">Hesab Nömrəsi: {{ Auth::user()->wallet->account_number }}</div>
                </div>

                <!-- BALANS ARTIRMA (DEPOSIT) FORMASI -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-700 mb-4">Balans Artır (Mədaxil)</h3>
                    <form action="{{ route('wallet.deposit') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-sm text-gray-600 mb-1">Məbləğ (AZN)</label>
                            <input type="number" name="amount" min="1" step="0.01" required class="w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded transition shadow">
                            Pulu Daxil Et
                        </button>
                    </form>
                </div>

                <!-- PUL ÇIXARMA (WITHDRAW) FORMASI -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-700 mb-4">Nağdlaşdırma (Məxaric)</h3>
                    <form action="{{ route('wallet.withdraw') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-sm text-gray-600 mb-1">Məbləğ (AZN)</label>
                            <input type="number" name="amount" min="1" step="0.01" required class="w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded transition shadow">
                            Balansdan Çıx
                        </button>
                    </form>
                </div>
            </div>

            <!-- ORTA HİSSƏ: PUL KÖÇÜRMƏ (TRANSFER) FORMASI -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-200 mb-6">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">Hesabdan Hesaba Pul Köçürmə </h3>
                <form action="{{ route('wallet.transfer') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">Alıcının Hesab Nömrəsi (Məs: ACCXXXXXX)</label>
                            <input type="text" name="account_number" required placeholder="ACC123456" class="w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">Göndəriləcək Məbləğ (AZN)</label>
                            <input type="number" name="amount" min="1" step="0.01" required placeholder="0.00" class="w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                    </div>
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded transition shadow">
                        Pulu Təhlükəsiz Göndər
                    </button>
                </form>
            </div>

            <!-- AŞAĞI HİSSƏ: ƏMƏLİYYAT TARİXÇƏSİ CƏDVƏLİ -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-200">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">Son Əməliyyatların Tarixçəsi (Audit Logs)</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-100 text-gray-700 text-sm uppercase">
                                <th class="p-3 border-b">Növ</th>
                                <th class="p-3 border-b">Məbləğ</th>
                                <th class="p-3 border-b">Açıqlama</th>
                                <th class="p-3 border-b">Tarix</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-600 text-sm">
                            @php
                                $walletId = Auth::user()->wallet->id;
                                $transactions = \App\Models\Transaction::where('sender_wallet_id', $walletId)
                                    ->orWhere('receiver_wallet_id', $walletId)
                                    ->orderBy('created_at', 'desc')
                                    ->get();
                            @endphp

                            @forelse($transactions as $tx)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="p-3 font-semibold">
                                        @if($tx->type == 'deposit')
                                            <span class="text-green-600">Mədaxil</span>
                                        @elseif($tx->type == 'withdraw')
                                            <span class="text-red-600">Məxaric</span>
                                        @else
                                            @if($tx->sender_wallet_id == $walletId)
                                                <span class="text-orange-600">Transfer ($\rightarrow$)</span>
                                            @else
                                                <span class="text-blue-600">Transfer ($\leftarrow$)</span>
                                            @endif
                                        @endif
                                    </td>
                                    <td class="p-3 font-bold">
                                        {{ number_format($tx->amount, 2) }} AZN
                                    </td>
                                    <td class="p-3 text-gray-500">
                                        {{ $tx->description }}
                                    </td>
                                    <td class="p-3 text-gray-400">
                                        {{ $tx->created_at->format('d.m.Y H:i') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="p-4 text-center text-gray-400">Hələ ki heç bir bank əməliyyatı mövcud deyil.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <!-- JAVASCRIPT MEXANİZMİ -->
    <script>
        var themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
        var themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');

        // Səhifə yüklənəndə əvvəlki seçimi yoxlayırıq (Standart olaraq .dark-mode istifadə edirik)
        if (localStorage.getItem('color-theme') === 'dark') {
            themeToggleLightIcon.classList.remove('hidden');
            document.documentElement.classList.add('dark-mode');
        } else {
            themeToggleDarkIcon.classList.remove('hidden');
            document.documentElement.classList.remove('dark-mode');
        }

        var themeToggleBtn = document.getElementById('theme-toggle');

        themeToggleBtn.addEventListener('click', function() {
            // İkonları dəyişdir
            themeToggleDarkIcon.classList.toggle('hidden');
            themeToggleLightIcon.classList.toggle('hidden');

            // Əgər dark-mode aktivdirsə sil və light rejiminə keç, yoxdursa aktiv et
            if (document.documentElement.classList.contains('dark-mode')) {
                document.documentElement.classList.remove('dark-mode');
                localStorage.setItem('color-theme', 'light');
            } else {
                document.documentElement.classList.add('dark-mode');
                localStorage.setItem('color-theme', 'dark');
            }
        });
    </script>
</x-app-layout>