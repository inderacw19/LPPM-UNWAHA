@extends('layouts.admin')

@section('content')
    <div class="p-6">

        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Katalog Buku</h1>
                <p class="text-sm text-gray-600">Manajemen data katalog buku.</p>
            </div>

            <a href="{{ route('admin.buku.create') }}"
                class="px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold">
                + Tambah Buku
            </a>
        </div>

        {{-- ALERT --}}
        @if (session('success'))
            <div class="mb-4 p-4 rounded-xl bg-green-100 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        FILTER
        {{-- <div class="bg-white border rounded-2xl shadow p-5 mb-6">
            <form action="{{ route('admin.buku.index') }}" method="GET">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                    {{-- FILTER TAHUN --}}
                    {{-- <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tahun</label>
                        <select name="tahun"
                            class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            <option value="">-- Semua Tahun --</option>
                            @foreach ($listTahun as $tahun)
                                <option value="{{ $tahun }}" {{ request('tahun') == $tahun ? 'selected' : '' }}>
                                    {{ $tahun }}
                                </option>
                            @endforeach
                        </select>
                    </div> --}}

                    {{-- FILTER FAKULTAS --}}
                    {{-- <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Fakultas</label>
                        <select name="fakultas"
                            class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            <option value="">-- Semua Fakultas --</option>
                            @foreach ($listFakultas as $fakultas)
                                <option value="{{ $fakultas }}"
                                    {{ request('fakultas') == $fakultas ? 'selected' : '' }}>
                                    {{ $fakultas }}
                                </option>
                            @endforeach
                        </select>
                    </div> --}}

                    {{-- FILTER PRODI --}}
                    {{-- <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Prodi</label>
                        <select name="prodi"
                            class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            <option value="">-- Semua Prodi --</option>
                            @foreach ($listProdi as $prodi)
                                <option value="{{ $prodi }}" {{ request('prodi') == $prodi ? 'selected' : '' }}>
                                    {{ $prodi }}
                                </option>
                            @endforeach
                        </select>
                    </div> --}}

                    {{-- BUTTON --}}
                    {{-- <div class="flex items-end gap-2">
                        <button type="submit"
                            class="w-full px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold">
                            Filter
                        </button>

                        <a href="{{ route('buku.index') }}"
                            class="w-full px-5 py-2 rounded-xl bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold text-center">
                            Reset
                        </a>
                    </div>

                </div>
            </form> --}}
        {{-- </div> --}}

        {{-- TABLE --}}
        <div class="bg-white rounded-2xl shadow border overflow-hidden">

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="p-3 text-left">No</th>
                            <th class="p-3 text-left">Cover</th>
                            <th class="p-3 text-left">Judul</th>
                            <th class="p-3 text-left">Pengarang</th>
                            <th class="p-3 text-left">ISBN</th>
                            <th class="p-3 text-left">Tahun</th>
                            <th class="p-3 text-left">Fakultas</th>
                            <th class="p-3 text-left">Prodi</th>
                            <th class="p-3 text-left">Harga</th>
                            <th class="p-3 text-left">Link Buku</th>
                            <th class="p-3 text-left">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($books as $book)
                            <tr class="border-t hover:bg-gray-50">

                                <td class="p-3">
                                    {{ ($books->currentPage() - 1) * $books->perPage() + $loop->iteration }}
                                </td>

                                <td class="p-3">
                                    @if ($book->cover)
                                        <img src="{{ asset('storage/' . $book->cover) }}"
                                            class="w-14 h-20 object-cover rounded-lg border">
                                    @else
                                        <span class="text-gray-400 text-xs">No Cover</span>
                                    @endif
                                </td>

                                <td class="p-3 font-semibold text-gray-800">
                                    {{ $book->judul }}
                                </td>

                                <td class="p-3">
                                    {{ $book->pengarang }}
                                </td>

                                <td class="p-3">
                                    {{ $book->isbn ?? '-' }}
                                </td>

                                <td class="p-3">
                                    {{ $book->tahun ?? '-' }}
                                </td>

                                <td class="p-3">
                                    {{ $book->fakultas ?? '-' }}
                                </td>

                                <td class="p-3">
                                    {{ $book->prodi ?? '-' }}
                                </td>

                                <td class="p-3 font-bold text-blue-600">
                                    Rp {{ number_format($book->harga ?? 0, 0, ',', '.') }}
                                </td>

                                <td class="p-3">
                                    @if ($book->link_buku)
                                        <a href="{{ $book->link_buku }}" target="_blank"
                                            class="text-blue-600 hover:underline">
                                            Lihat
                                        </a>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>

                                <td class="p-3">
                                    <div class="flex gap-2">

                                        <a href="{{ route('buku.edit', $book->id) }}"
                                            class="px-3 py-1 rounded-lg bg-yellow-500 hover:bg-yellow-600 text-white text-xs font-semibold">
                                            Edit
                                        </a>

                                        <form action="{{ route('buku.destroy', $book->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="px-3 py-1 rounded-lg bg-red-600 hover:bg-red-700 text-white text-xs font-semibold">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="p-6 text-center text-gray-500">
                                    Data buku belum tersedia.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="p-4">
                {{ $books->appends(request()->query())->links() }}
            </div>

        </div>

    </div>
@endsection
