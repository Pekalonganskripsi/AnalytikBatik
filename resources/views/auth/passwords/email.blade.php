<x-guest-layout>
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <h2 class="mt-6 text-center text-2xl font-bold tracking-tight text-[#1C4E80]">Atur Ulang Kata Sandi</h2>
        <p class="mt-2 text-center text-sm text-gray-600">
            Masukkan email Anda untuk menerima tautan pengaturan ulang kata sandi
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white py-8 px-6 shadow sm:rounded-lg sm:px-10 border border-[#8B5E3C]">
            <div class="mb-4 text-sm text-gray-600 text-center">
                {{ __('Lupa kata sandi? Tidak masalah. Beri tahu kami alamat email Anda dan kami akan mengirimkan tautan pengaturan ulang kata sandi yang memungkinkan Anda memilih yang baru.') }}
            </div>

            <!-- Session Status -->
            @if(session('status'))
                <div class="mb-4 text-sm font-medium text-green-600">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <!-- Email Address -->
                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700">Alamat Email</label>
                    <div class="mt-1">
                        <input id="email" name="email" type="email" required value="{{ old('email') }}" class="block w-full appearance-none rounded-md border border-gray-300 px-3 py-2 placeholder-gray-400 shadow-sm focus:border-[#1C4E80] focus:outline-none focus:ring-[#1C4E80] sm:text-sm">
                    </div>
                    @error('email')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between">
                    <a href="{{ route('login') }}" class="text-sm text-[#1C4E80] hover:text-[#0d3a66]">
                        Kembali ke login
                    </a>

                    <button type="submit" class="flex justify-center rounded-md border border-transparent bg-[#1C4E80] py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-[#0d3a66] focus:outline-none focus:ring-2 focus:ring-[#1C4E80] focus:ring-offset-2">
                        Kirim Tautan Atur Ulang
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>