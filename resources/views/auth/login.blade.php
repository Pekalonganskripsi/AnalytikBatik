<x-guest-layout>
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <h2 class="mt-6 text-center text-2xl font-bold tracking-tight text-[#1C4E80] batik-title">Masuk ke Akun Anda</h2>
        <p class="mt-2 text-center text-sm text-gray-600 batik-paragraph">
            Akses sistem estimasi harga batik tulis Anda
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="glass-card py-8 px-6 sm:px-10">
            <form class="space-y-6" method="POST" action="{{ route('login') }}">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-batik-blue batik-paragraph">Alamat Email</label>
                    <div class="mt-1">
                        <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}" class="block w-full appearance-none rounded-md border border-white/30 bg-white/30 backdrop-blur-sm px-3 py-2 placeholder-gray-300 text-gray-700 focus:border-batik-blue focus:outline-none focus:ring-batik-blue hover:border-batik-blue/50 transition duration-300 sm:text-sm">
                    </div>
                    @error('email')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-batik-blue batik-paragraph">Kata Sandi</label>
                    <div class="mt-1">
                        <input id="password" name="password" type="password" autocomplete="current-password" required class="block w-full appearance-none rounded-md border border-white/30 bg-white/30 backdrop-blur-sm px-3 py-2 placeholder-gray-300 text-gray-700 focus:border-batik-blue focus:outline-none focus:ring-batik-blue hover:border-batik-blue/50 transition duration-300 sm:text-sm">
                    </div>
                    @error('password')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember" name="remember" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-batik-blue focus:ring-batik-blue">
                        <label for="remember" class="ml-2 block text-sm text-batik-blue batik-paragraph">Ingat saya</label>
                    </div>

                    @if (Route::has('password.request'))
                        <div class="text-sm">
                            <a href="{{ route('password.request') }}" class="font-medium text-batik-blue hover:text-batik-dark-brown batik-paragraph">Lupa kata sandi?</a>
                        </div>
                    @endif
                </div>

                <div>
                    <x-glass-button variant="solid" type="submit" class="w-full">
                        Masuk
                    </x-glass-button>
                </div>
            </form>

            <div class="mt-6">
                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-white/40"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="bg-white/20 backdrop-blur-sm px-2 text-gray-300 batik-paragraph">atau</span>
                    </div>
                </div>

                <div class="mt-6">
                    <x-glass-button variant="solid" href="{{ route('register') }}" class="w-full bg-batik-dark-brown hover:bg-[#6d4a2d]">
                        Buat Akun Baru
                    </x-glass-button>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>