<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Riwayat Estimasi') }}
        </h2>
    </x-slot>

    <div class="py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-[#1C4E80] mb-2">Daftar Estimasi Saya</h1>
                <p class="text-gray-600">Riwayat estimasi harga batik tulis Anda</p>
            </div>

            <div class="flex flex-wrap justify-between items-center mb-6">
                <a href="{{ route('estimations.create') }}" class="bg-[#1C4E80] hover:bg-[#0d3a66] text-white font-medium py-2 px-4 rounded-lg transition duration-300 shadow-sm">
                    Buat Estimasi Baru
                </a>
            </div>

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6">
                    {{ session('success') }}
                </div>
            @endif

            @if($estimations->count() > 0)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis Kain</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kerumitan</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga Akhir</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($estimations as $estimation)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ $estimation->created_at->format('d M Y') }}</div>
                                            <div class="text-sm text-gray-500">{{ $estimation->created_at->format('H:i') }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ ucfirst($estimation->jenis_kain) }}</div>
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
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-bold text-[#1C4E80]">Rp {{ number_format($estimation->harga_final, 0, ',', '.') }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <div class="flex space-x-2">
                                                <a href="{{ route('estimations.show', $estimation->id) }}" class="text-[#1C4E80] hover:text-[#0d3a66] font-medium">Lihat</a>
                                                <a href="{{ route('estimations.edit', $estimation->id) }}" class="text-[#8B5E3C] hover:text-[#6d4a2d] font-medium">Edit</a>
                                                <form action="{{ route('estimations.destroy', $estimation->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-800 font-medium" onclick="return confirm('Apakah Anda yakin ingin menghapus estimasi ini?')">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
                        {{ $estimations->links() }}
                    </div>
                </div>
            @else
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <h3 class="text-lg font-medium text-gray-900 mb-1">Belum ada estimasi</h3>
                    <p class="text-gray-500 mb-6">Anda belum memiliki estimasi batik. Buat estimasi pertama Anda untuk melihatnya di sini.</p>
                    <a href="{{ route('estimations.create') }}" class="inline-flex items-center px-4 py-2 bg-[#1C4E80] border border-transparent rounded-md font-semibold text-sm text-white hover:bg-[#0d3a66] focus:bg-[#0d3a66] active:bg-[#0d3a66] focus:outline-none focus:ring-2 focus:ring-[#1C4E80] focus:ring-offset-2 transition ease-in-out duration-150">
                        Buat Estimasi Pertama Anda
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>