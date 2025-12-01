<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Buat Estimasi Harga Batik') }}
        </h2>
    </x-slot>

    <div class="py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-[#1C4E80] mb-2">Buat Estimasi Harga Batik</h1>
                <p class="text-gray-600 max-w-2xl mx-auto">Isi formulir berikut untuk membuat estimasi harga batik tulis Anda</p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                <div class="p-6 border-b border-gray-100">
                    <h2 class="text-xl font-bold text-[#1C4E80]">Detail Produk Batik</h2>
                    <p class="text-gray-600 text-sm">Silakan isi semua informasi yang diperlukan</p>
                </div>

                <form method="POST" action="{{ route('estimations.store') }}" class="p-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div class="space-y-4">
                            <div>
                                <label for="jenis_kain" class="block text-sm font-medium text-gray-700 mb-1">Jenis Kain</label>
                                <select id="jenis_kain" name="jenis_kain" required class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-[#1C4E80] focus:border-[#1C4E80] transition duration-150">
                                    <option value="">Pilih jenis kain</option>
                                    <option value="primisima">Primisima</option>
                                    <option value="katun">Katun</option>
                                    <option value="sutra">Sutra</option>
                                    <option value="linen">Linen</option>
                                    <option value="lainnya">Lainnya</option>
                                </select>
                            </div>

                            <div>
                                <label for="ukuran_kain" class="block text-sm font-medium text-gray-700 mb-1">Ukuran Kain</label>
                                <select id="ukuran_kain" name="ukuran_kain" required class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-[#1C4E80] focus:border-[#1C4E80] transition duration-150">
                                    <option value="">Pilih ukuran kain</option>
                                    <option value="kecil">Kecil (S)</option>
                                    <option value="sedang">Sedang (M)</option>
                                    <option value="besar">Besar (L/XL)</option>
                                </select>
                            </div>

                            <div>
                                <label for="kerumitan" class="block text-sm font-medium text-gray-700 mb-1">Tingkat Kerumitan Motif</label>
                                <select id="kerumitan" name="kerumitan" required class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-[#1C4E80] focus:border-[#1C4E80] transition duration-150">
                                    <option value="">Pilih tingkat kerumitan</option>
                                    <option value="sederhana">Sederhana</option>
                                    <option value="sedang">Sedang</option>
                                    <option value="rumit">Rumit</option>
                                </select>
                            </div>

                            <div>
                                <label for="jumlah_warna" class="block text-sm font-medium text-gray-700 mb-1">Jumlah Warna</label>
                                <input type="number" id="jumlah_warna" name="jumlah_warna" min="1" max="20" value="1" required class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-[#1C4E80] focus:border-[#1C4E80] transition duration-150">
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label for="jenis_pewarna" class="block text-sm font-medium text-gray-700 mb-1">Jenis Pewarna</label>
                                <select id="jenis_pewarna" name="jenis_pewarna" required class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-[#1C4E80] focus:border-[#1C4E80] transition duration-150">
                                    <option value="">Pilih jenis pewarna</option>
                                    <option value="alami">Alami (Tradisional)</option>
                                    <option value="sintetis">Sintetis (Modern)</option>
                                    <option value="campuran">Campuran</option>
                                </select>
                            </div>

                            <div>
                                <label for="lama_pengerjaan" class="block text-sm font-medium text-gray-700 mb-1">Lama Pengerjaan (Hari)</label>
                                <input type="number" id="lama_pengerjaan" name="lama_pengerjaan" min="1" max="100" value="7" required class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-[#1C4E80] focus:border-[#1C4E80] transition duration-150">
                            </div>

                            <div>
                                <label for="reputasi_pengrajin" class="block text-sm font-medium text-gray-700 mb-1">Reputasi Pengrajin</label>
                                <select id="reputasi_pengrajin" name="reputasi_pengrajin" required class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-[#1C4E80] focus:border-[#1C4E80] transition duration-150">
                                    <option value="">Pilih reputasi pengrajin</option>
                                    <option value="pemula">Pemula</option>
                                    <option value="ahli">Ahli</option>
                                    <option value="master">Master</option>
                                </select>
                            </div>

                            <div>
                                <label for="kondisi_pasar" class="block text-sm font-medium text-gray-700 mb-1">Kondisi Pasar Saat Ini</label>
                                <select id="kondisi_pasar" name="kondisi_pasar" required class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-[#1C4E80] focus:border-[#1C4E80] transition duration-150">
                                    <option value="">Pilih kondisi pasar</option>
                                    <option value="rendah">Rendah</option>
                                    <option value="sedang">Sedang</option>
                                    <option value="tinggi">Tinggi</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row justify-between items-center pt-6 border-t border-gray-100 gap-4">
                        <a href="{{ route('estimations.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition duration-300">
                            Kembali ke Daftar
                        </a>

                        <button type="submit" class="px-6 py-2 bg-[#1C4E80] text-white rounded-lg hover:bg-[#0d3a66] transition duration-300 shadow-sm">
                            Hitung Estimasi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>