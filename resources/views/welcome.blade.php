@extends('layouts.app')

@section('title', 'AnalytikBatik - Sistem Estimasi Harga Batik Tulis')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col md:flex-row items-center justify-between mb-16">
        <div class="md:w-1/2 mb-12 md:mb-0">
            <h1 class="text-4xl md:text-5xl font-bold text-batik-blue mb-6 leading-tight">
                Sistem Estimasi Harga <span class="text-batik-dark-brown">Batik Tulis</span> Terbaik
            </h1>
            <p class="text-lg text-gray-700 mb-8 max-w-lg">
                Platform digital untuk pelaku UMKM batik tulis dalam menentukan harga produk secara akurat menggunakan teknologi hybrid fuzzy logic dan sistem pakar berbasis aturan.
            </p>
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('login') }}" class="bg-batik-blue hover:bg-[#0d3a66] text-white font-bold py-3 px-8 rounded-lg transition duration-300 shadow-lg">
                    Masuk Sekarang
                </a>
                <a href="{{ route('register') }}" class="bg-white text-batik-blue border-2 border-batik-blue font-bold py-3 px-8 rounded-lg hover:bg-batik-light transition duration-300">
                    Daftar Baru
                </a>
            </div>
        </div>
        <div class="md:w-1/2 flex justify-center">
            <div class="relative w-full max-w-md">
                <!-- Main card -->
                <div class="glass-card p-8 max-w-md w-full relative z-10">
                    <div class="text-center mb-8">
                        <div class="mx-auto bg-gradient-to-r from-batik-blue to-batik-dark-brown w-12 h-12 rounded-full flex items-center justify-center mb-4 mx-auto">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <h2 class="text-2xl font-bold text-batik-blue mb-2">Masuk ke Akun Anda</h2>
                        <p class="text-gray-600">Akses sistem estimasi harga batik tulis</p>
                    </div>

                    <div class="space-y-4">
                        <a href="{{ route('login') }}" class="w-full flex justify-center items-center px-4 py-3 bg-gradient-to-r from-batik-blue to-[#0d3a66] text-white rounded-lg hover:opacity-90 transition duration-300 shadow-md font-medium">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                            </svg>
                            Masuk ke Akun
                        </a>

                        <div class="relative flex items-center py-4">
                            <div class="flex-grow border-t border-gray-300"></div>
                            <span class="flex-shrink mx-4 text-gray-500">atau</span>
                            <div class="flex-grow border-t border-gray-300"></div>
                        </div>

                        <a href="{{ route('register') }}" class="w-full flex justify-center items-center px-4 py-3 bg-gradient-to-r from-batik-dark-brown to-[#6d4a2d] text-white rounded-lg hover:opacity-90 transition duration-300 shadow-md font-medium">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                            </svg>
                            Buat Akun Baru
                        </a>
                    </div>
                </div>

                <!-- Decorative elements -->
                <div class="absolute -top-6 -left-6 w-24 h-24 rounded-full bg-batik-blue/10 z-0"></div>
                <div class="absolute -bottom-6 -right-6 w-32 h-32 rounded-full bg-batik-dark-brown/10 z-0"></div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="py-16">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-batik-blue mb-4">Keunggulan Batik Price Expert</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Sistem estimasi harga batik tulis terbaik dengan teknologi hybrid fuzzy logic dan sistem pakar</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="glass-card p-6 text-center">
                <div class="w-12 h-12 bg-batik-blue/10 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-batik-blue" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-batik-blue mb-2">Akurat</h3>
                <p class="text-gray-600">Menggunakan teknologi hybrid fuzzy logic dan rule-based system untuk estimasi akurat</p>
            </div>

            <div class="glass-card p-6 text-center">
                <div class="w-12 h-12 bg-batik-dark-brown/10 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-batik-dark-brown" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-batik-blue mb-2">Cepat</h3>
                <p class="text-gray-600">Proses estimasi harga hanya dalam hitungan detik</p>
            </div>

            <div class="glass-card p-6 text-center">
                <div class="w-12 h-12 bg-batik-light rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-batik-blue" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-batik-blue mb-2">Aman</h3>
                <p class="text-gray-600">Data Anda aman dan terlindungi dengan enkripsi tingkat tinggi</p>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="glass p-12 text-center rounded-3xl mb-16">
        <h2 class="text-3xl font-bold text-batik-blue mb-4">Siap Memulai?</h2>
        <p class="text-lg max-w-2xl mx-auto mb-8 text-batik-blue">Buat akun dan mulai estimasi harga batik tulis Anda hari ini</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('register') }}" class="bg-white text-batik-blue font-bold py-3 px-8 rounded-lg hover:bg-batik-light transition duration-300 shadow-lg">
                Daftar Sekarang
            </a>
            <a href="{{ route('login') }}" class="bg-transparent border-2 border-white text-white font-bold py-3 px-8 rounded-lg hover:bg-white/10 transition duration-300">
                Sudah Punya Akun? Masuk
            </a>
        </div>
    </div>
</div>
@endsection