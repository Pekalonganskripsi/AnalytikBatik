<x-guest-layout>
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <h2 class="mt-6 text-center text-2xl font-bold tracking-tight text-[#1C4E80]">Daftar Akun Baru</h2>
        <p class="mt-2 text-center text-sm text-gray-600">
            Buat akun untuk mengakses sistem estimasi harga batik tulis
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white py-8 px-6 shadow sm:rounded-lg sm:px-10 border border-[#8B5E3C]">
            <form class="space-y-6" method="POST" action="{{ route('register') }}">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                    <div class="mt-1">
                        <input id="name" name="name" type="text" required value="{{ old('name') }}" class="block w-full appearance-none rounded-md border border-gray-300 px-3 py-2 placeholder-gray-400 shadow-sm focus:border-[#1C4E80] focus:outline-none focus:ring-[#1C4E80] sm:text-sm">
                    </div>
                    @error('name')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="umkm_name" class="block text-sm font-medium text-gray-700">Nama UMKM</label>
                    <div class="mt-1">
                        <input id="umkm_name" name="umkm_name" type="text" required value="{{ old('umkm_name') }}" class="block w-full appearance-none rounded-md border border-gray-300 px-3 py-2 placeholder-gray-400 shadow-sm focus:border-[#1C4E80] focus:outline-none focus:ring-[#1C4E80] sm:text-sm">
                    </div>
                    @error('umkm_name')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Alamat Email</label>
                    <div class="mt-1">
                        <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}" class="block w-full appearance-none rounded-md border border-gray-300 px-3 py-2 placeholder-gray-400 shadow-sm focus:border-[#1C4E80] focus:outline-none focus:ring-[#1C4E80] sm:text-sm">
                    </div>
                    @error('email')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Kata Sandi</label>
                    <div class="mt-1">
                        <input id="password" name="password" type="password" autocomplete="new-password" required class="block w-full appearance-none rounded-md border border-gray-300 px-3 py-2 placeholder-gray-400 shadow-sm focus:border-[#1C4E80] focus:outline-none focus:ring-[#1C4E80] sm:text-sm">
                    </div>
                    @error('password')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Konfirmasi Kata Sandi</label>
                    <div class="mt-1">
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required class="block w-full appearance-none rounded-md border border-gray-300 px-3 py-2 placeholder-gray-400 shadow-sm focus:border-[#1C4E80] focus:outline-none focus:ring-[#1C4E80] sm:text-sm">
                    </div>
                </div>

                <div>
                    <button type="submit" class="flex w-full justify-center rounded-md border border-transparent bg-[#1C4E80] py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-[#0d3a66] focus:outline-none focus:ring-2 focus:ring-[#1C4E80] focus:ring-offset-2">
                        Daftar
                    </button>
                </div>
            </form>

            <div class="mt-6">
                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-300"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="bg-white px-2 text-gray-500">sudah punya akun?</span>
                    </div>
                </div>

                <div class="mt-6">
                    <a href="{{ route('login') }}" class="flex w-full justify-center rounded-md border border-transparent bg-[#8B5E3C] py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-[#6d4a2d] focus:outline-none focus:ring-2 focus:ring-[#8B5E3C] focus:ring-offset-2">
                        Masuk ke Akun
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>