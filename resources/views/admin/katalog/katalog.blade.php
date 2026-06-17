@extends('layouts.admin')

@section('content')
<div class="p-6">

    {{-- HEADER --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Tambah Buku</h1>
        <p class="text-sm text-gray-600">Input data buku untuk katalog.</p>
    </div>

    {{-- FORM --}}
    <div class="bg-white rounded-2xl shadow p-6 border">

        <form action="{{ route('admin.buku.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- COVER --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Cover Buku <span class="text-red-500">*</span>
                    </label>
                    <input type="file" name="cover"
                        class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        accept="image/*">

                    @error('cover')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror

                    <p class="text-xs text-gray-500 mt-1">Format: JPG/PNG. Maksimal 2MB.</p>
                </div>

                {{-- JUDUL --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Judul Buku <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="judul" value="{{ old('judul') }}"
                        class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        placeholder="Masukkan judul buku">

                    @error('judul')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- PENGARANG --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Pengarang <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="pengarang" value="{{ old('pengarang') }}"
                        class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        placeholder="Nama pengarang">

                    @error('pengarang')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- PENYUNTING --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Penyunting
                    </label>
                    <input type="text" name="penyunting" value="{{ old('penyunting') }}"
                        class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        placeholder="Nama penyunting">

                    @error('penyunting')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- DESAIN --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Desain Sampul & Tata Letak
                    </label>
                    <input type="text" name="desain_sampul_tata_letak" value="{{ old('desain_sampul_tata_letak') }}"
                        class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        placeholder="Nama/deskripsi desain">

                    @error('desain_sampul_tata_letak')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- ISBN --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        No ISBN
                    </label>
                    <input type="text" name="isbn" value="{{ old('isbn') }}"
                        class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        placeholder="Contoh: 978-602-xxxxxx">

                    @error('isbn')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- TAHUN --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Tahun Terbit
                    </label>
                    <input type="number" name="tahun" value="{{ old('tahun') }}"
                        class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        placeholder="2025">

                    @error('tahun')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- HALAMAN --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Jumlah Halaman
                    </label>
                    <input type="number" name="halaman" value="{{ old('halaman') }}"
                        class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        placeholder="Misal: 120">

                    @error('halaman')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- UKURAN --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Ukuran Buku
                    </label>
                    <input type="text" name="ukuran_buku" value="{{ old('ukuran_buku') }}"
                        class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        placeholder="Contoh: A5 / 14.8 x 21 cm">

                    @error('ukuran_buku')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- HARGA --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Harga Buku <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="harga" value="{{ old('harga') }}"
                        class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        placeholder="Misal: 75000">

                    @error('harga')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- LINK --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Link Buku <span class="text-red-500">*</span>
                    </label>
                    <input type="url" name="link_buku" value="{{ old('link_buku') }}"
                        class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        placeholder="https://...">

                    @error('link_buku')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- BUTTON --}}
            <div class="flex items-center justify-end gap-3 mt-8">
                <a href="{{ route('admin.buku.index') }}"
                    class="px-5 py-2 rounded-xl bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold">
                    Kembali
                </a>

                <button type="submit"
                    class="px-6 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold">
                    Simpan Buku
                </button>
            </div>

        </form>
    </div>
</div>
@endsection