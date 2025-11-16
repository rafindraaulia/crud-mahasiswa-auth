<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Home') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    {{-- Konten Dashboard Kustom --}}
                    <div class="flex flex-col md:flex-row items-center">
                        {{-- Ganti 'logo.png' dengan path logo Anda di folder 'public' --}}
                        <img src="{{ asset('image/LOGO USMJAYA.png') }}" alt="Logo USM" class="h-40 w-40 mb-4 md:mb-0 md:mr-6">
                        
                        <div>
                            <h3 class="text-2xl font-bold mb-2">Tabel Mahasiswa</h3>
                            <p class="text-gray-600 mb-4">
                                Kelola data mahasiswa dengan mudah — tambah, ubah, atau hapus data mahasiswa.
                            </p>
                            <a href="{{ route('mahasiswa.index') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 active:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Lihat Data Mahasiswa
                            </a>
                        </div>
                    </div>
                    {{-- Akhir Konten Kustom --}}

                </div>
            </div>
        </div>
    </div>
</x-app-layout>