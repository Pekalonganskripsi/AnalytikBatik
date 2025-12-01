<x-app-layout>
    <!-- Hero Section -->
    <div class="py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-12">
                <h1 class="text-4xl font-bold text-batik-blue mb-4">Selamat Datang di AnalytikBatik</h1>
                <p class="text-lg text-gray-700 max-w-2xl mx-auto">Sistem canggih untuk estimasi harga batik tulis berbasis Hybrid Fuzzy Logic + Rule-Based Expert System.</p>
            </div>

            <!-- Stats Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <x-glass-card class="p-6">
                    <div>
                        <p class="text-sm text-gray-600">Total Estimasi</p>
                        <p class="text-3xl font-bold text-batik-blue">{{ Auth::user()->estimations()->count() }}</p>
                    </div>
                </x-glass-card>

                <x-glass-card class="p-6">
                    <div>
                        <p class="text-sm text-gray-600">Estimasi Terbaru</p>
                        <p class="text-3xl font-bold text-batik-dark-brown">
                            {{ Auth::user()->estimations()->latest()->first() ? 'Rp ' . number_format(Auth::user()->estimations()->latest()->first()->harga_final, 0, ',', '.') : 'Rp 0' }}
                        </p>
                    </div>
                </x-glass-card>

                <x-glass-card class="p-6">
                    <div>
                        <p class="text-sm text-gray-600">UMKM Anda</p>
                        <p class="text-3xl font-bold text-batik-blue">{{ Str::limit(Auth::user()->umkm_name, 15) }}</p>
                    </div>
                </x-glass-card>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-wrap gap-4 mb-8 justify-center">
                <x-glass-button variant="solid" href="{{ route('estimations.create') }}">
                    Buat Estimasi Baru
                </x-glass-button>
                <x-glass-button variant="outline" href="{{ route('estimations.index') }}">
                    Lihat Riwayat
                </x-glass-button>
            </div>

            <!-- Recent Estimations -->
            <x-glass-card class="overflow-hidden">
                <div class="px-6 py-5 border-b border-batik-dark-brown/30 flex flex-col sm:flex-row justify-between items-start sm:items-center">
                    <div>
                        <h2 class="text-xl font-bold text-batik-blue">Estimasi Terbaru</h2>
                        <p class="text-gray-600">Daftar estimasi batik terakhir Anda</p>
                    </div>
                    <a href="{{ route('estimations.index') }}" class="mt-3 sm:mt-0 bg-batik-dark-brown hover:bg-[#6d4a2d] text-white px-4 py-2 rounded-lg transition duration-300 text-sm">
                        Lihat Semua
                    </a>
                </div>

                @if(Auth::user()->estimations()->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead class="bg-white/30">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-batik-blue uppercase tracking-wider">Tanggal</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-batik-blue uppercase tracking-wider">Jenis Kain</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-batik-blue uppercase tracking-wider">Kerumitan</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-batik-blue uppercase tracking-wider">Harga</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-batik-blue uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/30">
                                @foreach(Auth::user()->estimations()->latest()->take(5)->get() as $estimation)
                                    <tr class="hover:bg-white/20">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-800">{{ $estimation->created_at->format('d M Y') }}</div>
                                            <div class="text-sm text-gray-600">{{ $estimation->created_at->format('H:i') }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-800">{{ ucfirst($estimation->jenis_kain) }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                                @if($estimation->kerumitan === 'rumit') bg-red-100 text-red-800
                                                @elseif($estimation->kerumitan === 'sedang') bg-yellow-100 text-yellow-800
                                                @else bg-green-100 text-green-800
                                                @endif">
                                                {{ ucfirst($estimation->kerumitan) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-batik-blue">
                                            Rp {{ number_format($estimation->harga_final, 0, ',', '.') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <a href="{{ route('estimations.show', $estimation->id) }}" class="text-batik-turquoise hover:text-batik-coral font-medium">Lihat</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-12 text-center">
                        <h3 class="text-lg font-medium text-gray-800 mb-1">Belum ada estimasi</h3>
                        <p class="text-gray-600 mb-6">Buat estimasi pertama Anda untuk melihatnya di sini</p>
                        <x-glass-button variant="solid" href="{{ route('estimations.create') }}">
                            Buat Estimasi Sekarang
                        </x-glass-button>
                    </div>
                @endif
            </x-glass-card>

            <!-- Info Section -->
            <x-glass-card class="mt-8 p-6">
                <div>
                    <div>
                        <h3 class="text-lg font-bold text-batik-blue mb-2">Tentang AnalytikBatik</h3>
                        <p class="text-gray-700">Aplikasi ini menggunakan sistem hibrida yang menggabungkan pendekatan Rule-Based dan Fuzzy Logic untuk memberikan estimasi harga batik tulis yang akurat berdasarkan berbagai faktor seperti jenis kain, ukuran, tingkat kerumitan motif, jumlah warna, jenis pewarna, lama pengerjaan, reputasi pengrajin, dan kondisi pasar.</p>
                    </div>
                </div>
            </x-glass-card>
        </div>
    </div>
</x-app-layout>