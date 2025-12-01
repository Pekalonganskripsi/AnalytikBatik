<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Edit Estimasi Harga Batik') }}
        </h2>
    </x-slot>

    <div class="py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <div class="mb-6">
                <a href="{{ route('estimations.show', $estimation->id) }}" class="text-[#1C4E80] hover:text-[#0d3a66] font-medium">
                    Kembali ke Detail Estimasi
                </a>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                <div class="p-6 border-b border-gray-100">
                    <h1 class="text-2xl font-bold text-[#1C4E80]">Edit Estimasi</h1>
                    <p class="text-gray-600">Ubah informasi estimasi batik Anda</p>
                </div>

                <form method="POST" action="{{ route('estimations.update', $estimation->id) }}" class="p-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div class="space-y-4">
                            <div>
                                <label for="jenis_kain" class="block text-sm font-medium text-gray-700 mb-1">Jenis Kain</label>
                                <select id="jenis_kain" name="jenis_kain" required class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-[#1C4E80] focus:border-[#1C4E80] transition duration-150">
                                    <option value="primisima" {{ $estimation->jenis_kain === 'primisima' ? 'selected' : '' }}>Primisima</option>
                                    <option value="katun" {{ $estimation->jenis_kain === 'katun' ? 'selected' : '' }}>Katun</option>
                                    <option value="sutra" {{ $estimation->jenis_kain === 'sutra' ? 'selected' : '' }}>Sutra</option>
                                    <option value="linen" {{ $estimation->jenis_kain === 'linen' ? 'selected' : '' }}>Linen</option>
                                    <option value="lainnya" {{ $estimation->jenis_kain === 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                            </div>

                            <div>
                                <label for="ukuran_kain" class="block text-sm font-medium text-gray-700 mb-1">Ukuran Kain</label>
                                <select id="ukuran_kain" name="ukuran_kain" required class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-[#1C4E80] focus:border-[#1C4E80] transition duration-150">
                                    <option value="kecil" {{ $estimation->ukuran_kain === 'kecil' ? 'selected' : '' }}>Kecil (S)</option>
                                    <option value="sedang" {{ $estimation->ukuran_kain === 'sedang' ? 'selected' : '' }}>Sedang (M)</option>
                                    <option value="besar" {{ $estimation->ukuran_kain === 'besar' ? 'selected' : '' }}>Besar (L/XL)</option>
                                </select>
                            </div>

                            <div>
                                <label for="kerumitan" class="block text-sm font-medium text-gray-700 mb-1">Tingkat Kerumitan Motif</label>
                                <select id="kerumitan" name="kerumitan" required class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-[#1C4E80] focus:border-[#1C4E80] transition duration-150">
                                    <option value="sederhana" {{ $estimation->kerumitan === 'sederhana' ? 'selected' : '' }}>Sederhana</option>
                                    <option value="sedang" {{ $estimation->kerumitan === 'sedang' ? 'selected' : '' }}>Sedang</option>
                                    <option value="rumit" {{ $estimation->kerumitan === 'rumit' ? 'selected' : '' }}>Rumit</option>
                                </select>
                            </div>

                            <div>
                                <label for="jumlah_warna" class="block text-sm font-medium text-gray-700 mb-1">Jumlah Warna</label>
                                <input type="number" id="jumlah_warna" name="jumlah_warna" min="1" max="20" value="{{ $estimation->jumlah_warna }}" required class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-[#1C4E80] focus:border-[#1C4E80] transition duration-150">
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label for="jenis_pewarna" class="block text-sm font-medium text-gray-700 mb-1">Jenis Pewarna</label>
                                <select id="jenis_pewarna" name="jenis_pewarna" required class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-[#1C4E80] focus:border-[#1C4E80] transition duration-150">
                                    <option value="alami" {{ $estimation->jenis_pewarna === 'alami' ? 'selected' : '' }}>Alami (Tradisional)</option>
                                    <option value="sintetis" {{ $estimation->jenis_pewarna === 'sintetis' ? 'selected' : '' }}>Sintetis (Modern)</option>
                                    <option value="campuran" {{ $estimation->jenis_pewarna === 'campuran' ? 'selected' : '' }}>Campuran</option>
                                </select>
                            </div>

                            <div>
                                <label for="lama_pengerjaan" class="block text-sm font-medium text-gray-700 mb-1">Lama Pengerjaan (Hari)</label>
                                <input type="number" id="lama_pengerjaan" name="lama_pengerjaan" min="1" max="100" value="{{ $estimation->lama_pengerjaan }}" required class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-[#1C4E80] focus:border-[#1C4E80] transition duration-150">
                            </div>

                            <div>
                                <label for="reputasi_pengrajin" class="block text-sm font-medium text-gray-700 mb-1">Reputasi Pengrajin</label>
                                <select id="reputasi_pengrajin" name="reputasi_pengrajin" required class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-[#1C4E80] focus:border-[#1C4E80] transition duration-150">
                                    <option value="pemula" {{ $estimation->reputasi_pengrajin === 'pemula' ? 'selected' : '' }}>Pemula</option>
                                    <option value="ahli" {{ $estimation->reputasi_pengrajin === 'ahli' ? 'selected' : '' }}>Ahli</option>
                                    <option value="master" {{ $estimation->reputasi_pengrajin === 'master' ? 'selected' : '' }}>Master</option>
                                </select>
                            </div>

                            <div>
                                <label for="kondisi_pasar" class="block text-sm font-medium text-gray-700 mb-1">Kondisi Pasar Saat Ini</label>
                                <select id="kondisi_pasar" name="kondisi_pasar" required class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-[#1C4E80] focus:border-[#1C4E80] transition duration-150">
                                    <option value="rendah" {{ $estimation->kondisi_pasar === 'rendah' ? 'selected' : '' }}>Rendah</option>
                                    <option value="sedang" {{ $estimation->kondisi_pasar === 'sedang' ? 'selected' : '' }}>Sedang</option>
                                    <option value="tinggi" {{ $estimation->kondisi_pasar === 'tinggi' ? 'selected' : '' }}>Tinggi</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-4 justify-end pt-6 border-t border-gray-100">
                        <a href="{{ route('estimations.show', $estimation->id) }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition duration-300 font-medium">
                            Batal
                        </a>
                        <button type="submit" class="px-6 py-2 bg-[#1C4E80] text-white rounded-lg hover:bg-[#0d3a66] transition duration-300 font-medium">
                            Perbarui Estimasi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>