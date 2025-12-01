<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Detail Estimasi Harga Batik') }}
        </h2>
    </x-slot>

    <div class="py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <div class="mb-6">
                <a href="{{ route('estimations.index') }}" class="text-[#1C4E80] hover:text-[#0d3a66] font-medium">
                    Kembali ke Daftar Estimasi
                </a>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100">
                    <div class="flex justify-between items-start">
                        <div>
                            <h1 class="text-2xl font-bold text-[#1C4E80] mb-2">Detail Estimasi</h1>
                            <p class="text-gray-600">Rincian estimasi harga batik tulis Anda</p>
                        </div>
                        <div class="text-right">
                            <div class="text-2xl font-bold text-[#1C4E80]">Rp {{ number_format($estimation->harga_final, 0, ',', '.') }}</div>
                            <div class="text-sm text-gray-500">Harga Final</div>
                        </div>
                    </div>
                </div>

                <!-- Information Cards -->
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div class="bg-gray-50 p-5 rounded-lg border border-gray-100">
                            <h3 class="text-lg font-semibold text-[#1C4E80] mb-4">Detail Produk</h3>
                            <div class="space-y-3">
                                <div>
                                    <p class="text-sm text-gray-500">Jenis Kain</p>
                                    <p class="font-medium">{{ ucfirst($estimation->jenis_kain) }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Ukuran Kain</p>
                                    <p class="font-medium">{{ ucfirst($estimation->ukuran_kain) }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Kerumitan Motif</p>
                                    <p class="font-medium">{{ ucfirst(str_replace('_', ' ', $estimation->kerumitan)) }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Jumlah Warna</p>
                                    <p class="font-medium">{{ $estimation->jumlah_warna }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 p-5 rounded-lg border border-gray-100">
                            <h3 class="text-lg font-semibold text-[#1C4E80] mb-4">Detail Produksi</h3>
                            <div class="space-y-3">
                                <div>
                                    <p class="text-sm text-gray-500">Jenis Pewarna</p>
                                    <p class="font-medium">{{ ucfirst($estimation->jenis_pewarna) }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Lama Pengerjaan</p>
                                    <p class="font-medium">{{ $estimation->lama_pengerjaan }} hari</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Reputasi Pengrajin</p>
                                    <p class="font-medium">{{ ucfirst($estimation->reputasi_pengrajin) }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Kondisi Pasar</p>
                                    <p class="font-medium">{{ ucfirst($estimation->kondisi_pasar) }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Price Breakdown -->
                    <div class="bg-gray-50 p-6 rounded-lg border border-gray-100 mb-8">
                        <h2 class="text-xl font-bold text-[#1C4E80] mb-4">Rincian Harga</h2>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    <tr>
                                        <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">Harga Dasar (Rule-Based)</td>
                                        <td class="px-4 py-4 whitespace-nowrap text-sm">Rp {{ number_format($estimation->harga_rule, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">Kategori Fuzzy</td>
                                        <td class="px-4 py-4 whitespace-nowrap text-sm">{{ ucfirst($estimation->kategori_fuzzy) }}</td>
                                    </tr>
                                    <tr class="bg-[#F3EDE2]">
                                        <td class="px-4 py-4 whitespace-nowrap text-sm font-bold">Harga Akhir</td>
                                        <td class="px-4 py-4 whitespace-nowrap text-sm font-bold text-[#1C4E80]">Rp {{ number_format($estimation->harga_final, 0, ',', '.') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Note Section -->
                    <div class="bg-[#F3EDE2] p-6 rounded-lg border border-[#8B5E3C]/30 mb-6">
                        <h3 class="text-lg font-bold text-[#1C4E80] mb-2">Catatan</h3>
                        <p class="text-gray-700">Estimasi harga ini dihitung menggunakan sistem hibrida berbasis aturan (rule-based) dan logika fuzzy. Harga akhir merupakan hasil dari penggabungan kedua metode untuk memberikan penilaian yang lebih akurat terhadap nilai batik tulis.</p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-wrap gap-4 justify-end">
                        <a href="{{ route('estimations.edit', $estimation->id) }}" class="px-4 py-2 bg-[#8B5E3C] text-white rounded-lg hover:bg-[#6d4a2d] transition duration-300 font-medium">
                            Edit Estimasi
                        </a>
                        <form action="{{ route('estimations.destroy', $estimation->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition duration-300 font-medium" onclick="return confirm('Apakah Anda yakin ingin menghapus estimasi ini?')">
                                Hapus Estimasi
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>