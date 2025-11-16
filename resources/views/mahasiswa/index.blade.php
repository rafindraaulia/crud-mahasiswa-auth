<x-app-layout>
    {{-- Header Halaman --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Data Mahasiswa') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    {{-- Tampilkan Pesan Sukses --}}
                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif

                    {{-- AWAL: Sembunyikan Form Tambah jika bukan admin --}}
                    @if(Auth::user()->role === 'admin')
                        {{-- Judul Form Tambah --}}
                        <h3 class="font-semibold text-lg text-gray-800 leading-tight mb-4">
                            Tambah Mahasiswa
                        </h3>

                        {{-- Form Tambah Data --}}
                        <form action="{{ route('mahasiswa.store') }}" method="POST" class="space-y-4">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <x-input-label for="nim" :value="__('NIM')" />
                                    <x-text-input id="nim" class="block mt-1 w-full" type="text" name="nim" :value="old('nim')" required autofocus />
                                    <x-input-error :messages="$errors->get('nim')" class="mt-2" />
                                </div>
                                <div>
                                    <x-input-label for="nama" :value="__('Nama')" />
                                    <x-text-input id="nama" class="block mt-1 w-full" type="text" name="nama" :value="old('nama')" required />
                                    <x-input-error :messages="$errors->get('nama')" class="mt-2" />
                                </div>
                                <div>
                                    <x-input-label for="fakultas" :value="__('Fakultas')" />
                                    <x-text-input id="fakultas" class="block mt-1 w-full" type="text" name="fakultas" :value="old('fakultas')" required />
                                    <x-input-error :messages="$errors->get('fakultas')" class="mt-2" />
                                </div>
                            </div>
                            <x-primary-button type="submit">
                                {{ __('Tambah') }}
                            </x-primary-button>
                        </form>

                        <hr class="my-6">
                    @endif
                    {{-- AKHIR: Sembunyikan Form Tambah --}}


                    {{-- Judul Tabel --}}
                    <h3 class="font-semibold text-lg text-gray-800 leading-tight mb-4">
                        Tabel Mahasiswa
                    </h3>

                    {{-- Tabel Data --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y-2 divide-gray-200 bg-white text-sm">
                            <thead class="text-left">
                                <tr>
                                    <th class="whitespace-nowrap px-4 py-2 font-medium text-gray-900">NIM</th>
                                    <th class="whitespace-nowrap px-4 py-2 font-medium text-gray-900">Nama</th>
                                    <th class="whitespace-nowrap px-4 py-2 font-medium text-gray-900">Fakultas</th>
                                    
                                    {{-- Sembunyikan Header Aksi jika bukan admin --}}
                                    @if(Auth::user()->role === 'admin')
                                        <th class="whitespace-nowrap px-4 py-2 font-medium text-gray-900">Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                    
                            <tbody class="divide-y divide-gray-200">
                                @forelse ($mahasiswas as $mhs)
                                <tr>
                                    <td class="whitespace-nowrap px-4 py-2 font-medium text-gray-900">{{ $mhs->nim }}</td>
                                    <td class="whitespace-nowrap px-4 py-2 text-gray-700">{{ $mhs->nama }}</td>
                                    <td class="whitespace-nowrap px-4 py-2 text-gray-700">{{ $mhs->fakultas }}</td>
                                    
                                    {{-- Sembunyikan Tombol Aksi jika bukan admin --}}
                                    @if(Auth::user()->role === 'admin')
                                        <td class="whitespace-nowrap px-4 py-2">
                                            <div class="flex space-x-2">
                                                {{-- Tombol Edit --}}
                                                <a href="{{ route('mahasiswa.edit', $mhs->id) }}" class="inline-block rounded bg-gray-600 px-4 py-2 text-xs font-medium text-white hover:bg-gray-700">
                                                    Edit
                                                </a>
                                                
                                                {{-- Tombol Hapus (dalam form) --}}
                                                <form action="{{ route('mahasiswa.destroy', $mhs->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="inline-block rounded bg-red-600 px-4 py-2 text-xs font-medium text-white hover:bg-red-700">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    @endif
                                    {{-- Akhir Sembunyikan Tombol Aksi --}}

                                </tr>
                                @empty
                                <tr>
                                    {{-- PERBAIKI COLSPAN: 4 jika admin, 3 jika user biasa --}}
                                    <td colspan="{{ Auth::user()->role === 'admin' ? '4' : '3' }}" class="whitespace-nowrap px-4 py-2 text-center text-gray-500">
                                        Tidak ada data mahasiswa.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    {{-- Link Paginasi --}}
                    <div class="mt-4">
                        {{ $mahasiswas->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>