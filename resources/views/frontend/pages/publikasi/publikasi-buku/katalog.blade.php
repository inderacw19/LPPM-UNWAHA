@extends('frontend.layout.app')

@section('content')
    <div class="bg-gray-50 min-h-screen py-10">
        <div class="max-w-7xl mx-auto px-6">

            {{-- HEADER --}}
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Katalog Buku</h1>
                    <p class="text-gray-600 text-sm">Daftar buku yang tersedia untuk dilihat dan dibeli.</p>
                </div>

                {{-- SEARCH --}}
                <div class="w-full md:w-1/3">
                    <input type="text" id="searchInput" placeholder="Cari judul / pengarang..."
                        class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
            </div>

            {{-- GRID CARD --}}
            <div id="bookGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($books as $book)
                    <div class="book-card bg-white rounded-2xl shadow hover:shadow-lg transition cursor-pointer overflow-hidden border"
                        data-title="{{ strtolower($book->judul) }}" data-author="{{ strtolower($book->pengarang) }}"
                        onclick="openBookModal({{ $book->id }})">

                        {{-- COVER --}}
                        <div class="h-56 bg-gray-100 flex items-center justify-center overflow-hidden">
                            @if ($book->cover)
                                <img src="{{ asset('storage/' . $book->cover) }}" alt="Cover {{ $book->judul }}"
                                    class="w-full h-full object-cover">
                            @else
                                <div class="text-gray-400 text-sm">Tidak ada cover</div>
                            @endif
                        </div>

                        {{-- INFO --}}
                        <div class="p-4">
                            <h2 class="font-semibold text-gray-800 line-clamp-2">
                                {{ $book->judul }}
                            </h2>
                            <p class="text-sm text-gray-600 mt-1 line-clamp-1">
                                {{ $book->pengarang }}
                            </p>

                            <div class="flex items-center justify-between mt-3">
                                <span class="text-xs text-gray-500">
                                    {{ $book->tahun ?? '-' }}
                                </span>

                                <span class="text-sm font-bold text-blue-600">
                                    Rp {{ number_format($book->harga ?? 0, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- DATA DETAIL HIDDEN (untuk modal) --}}
                    <div id="bookData-{{ $book->id }}" class="hidden">
                        <div data-cover="{{ $book->cover ? asset('storage/' . $book->cover) : '' }}"
                            data-judul="{{ $book->judul }}" data-pengarang="{{ $book->pengarang }}"
                            data-penyunting="{{ $book->penyunting }}" data-desain="{{ $book->desain_sampul_tata_letak }}"
                            data-isbn="{{ $book->isbn }}" data-tahun="{{ $book->tahun }}"
                            data-halaman="{{ $book->halaman }}" data-ukuran="{{ $book->ukuran_buku }}"
                            data-harga="Rp {{ number_format($book->harga ?? 0, 0, ',', '.') }}"
                            data-link="{{ $book->link_buku }}">
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- EMPTY RESULT --}}
            <div id="emptyMessage" class="hidden text-center text-gray-500 mt-10">
                Buku tidak ditemukan.
            </div>
        </div>
    </div>


    {{-- MODAL DETAIL --}}
    <div id="bookModal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 px-4">

        <div class="bg-white w-full max-w-4xl rounded-2xl shadow-lg overflow-hidden relative animate-fadeIn">

            {{-- CLOSE --}}
            <button onclick="closeBookModal()"
                class="absolute top-3 right-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-full w-10 h-10 flex items-center justify-center">
                ✕
            </button>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-6">

                {{-- COVER --}}
                <div class="bg-gray-100 rounded-xl overflow-hidden flex items-center justify-center">
                    <img id="modalCover" src="" class="w-full h-[400px] object-cover hidden" alt="Cover Buku">
                    <div id="modalCoverEmpty" class="text-gray-400 text-sm hidden">
                        Tidak ada cover
                    </div>
                </div>

                {{-- DETAIL --}}
                <div>
                    <h2 id="modalJudul" class="text-xl font-bold text-gray-800 mb-3"></h2>

                    <div class="space-y-2 text-sm text-gray-700">
                        <p><span class="font-semibold">Pengarang:</span> <span id="modalPengarang"></span></p>
                        <p><span class="font-semibold">Penyunting:</span> <span id="modalPenyunting"></span></p>
                        <p><span class="font-semibold">Desain Sampul & Tata Letak:</span> <span id="modalDesain"></span></p>
                        <p><span class="font-semibold">No ISBN:</span> <span id="modalIsbn"></span></p>
                        <p><span class="font-semibold">Tahun:</span> <span id="modalTahun"></span></p>
                        <p><span class="font-semibold">Halaman:</span> <span id="modalHalaman"></span></p>
                        <p><span class="font-semibold">Ukuran Buku:</span> <span id="modalUkuran"></span></p>
                        <p><span class="font-semibold">Harga:</span> <span id="modalHarga"
                                class="text-blue-600 font-bold"></span></p>
                    </div>

                    {{-- LINK --}}
                    <div class="mt-6">
                        <a id="modalLink" href="#" target="_blank"
                            class="inline-block w-full text-center bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-3 rounded-xl transition">
                            Buka Link Buku
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- SCRIPT --}}
    <script>
        function openBookModal(id) {
            let container = document.querySelector('#bookData-' + id + ' div');

            let cover = container.getAttribute('data-cover');
            let judul = container.getAttribute('data-judul');
            let pengarang = container.getAttribute('data-pengarang');
            let penyunting = container.getAttribute('data-penyunting');
            let desain = container.getAttribute('data-desain');
            let isbn = container.getAttribute('data-isbn');
            let tahun = container.getAttribute('data-tahun');
            let halaman = container.getAttribute('data-halaman');
            let ukuran = container.getAttribute('data-ukuran');
            let harga = container.getAttribute('data-harga');
            let link = container.getAttribute('data-link');

            document.getElementById('modalJudul').innerText = judul ?? '-';
            document.getElementById('modalPengarang').innerText = pengarang ?? '-';
            document.getElementById('modalPenyunting').innerText = penyunting ?? '-';
            document.getElementById('modalDesain').innerText = desain ?? '-';
            document.getElementById('modalIsbn').innerText = isbn ?? '-';
            document.getElementById('modalTahun').innerText = tahun ?? '-';
            document.getElementById('modalHalaman').innerText = halaman ?? '-';
            document.getElementById('modalUkuran').innerText = ukuran ?? '-';
            document.getElementById('modalHarga').innerText = harga ?? '-';

            let modalLink = document.getElementById('modalLink');
            if (link && link !== '-') {
                modalLink.href = link;
                modalLink.classList.remove('hidden');
            } else {
                modalLink.href = "#";
                modalLink.classList.add('hidden');
            }

            let img = document.getElementById('modalCover');
            let empty = document.getElementById('modalCoverEmpty');

            if (cover) {
                img.src = cover;
                img.classList.remove('hidden');
                empty.classList.add('hidden');
            } else {
                img.classList.add('hidden');
                empty.classList.remove('hidden');
            }

            document.getElementById('bookModal').classList.remove('hidden');
            document.getElementById('bookModal').classList.add('flex');
        }

        function closeBookModal() {
            document.getElementById('bookModal').classList.add('hidden');
            document.getElementById('bookModal').classList.remove('flex');
        }

        // Close modal when clicking outside
        document.getElementById('bookModal').addEventListener('click', function(e) {
            if (e.target === this) closeBookModal();
        });

        // SEARCH FILTER
        document.getElementById('searchInput').addEventListener('keyup', function() {
            let keyword = this.value.toLowerCase();
            let cards = document.querySelectorAll('.book-card');
            let found = false;

            cards.forEach(card => {
                let title = card.getAttribute('data-title');
                let author = card.getAttribute('data-author');

                if (title.includes(keyword) || author.includes(keyword)) {
                    card.style.display = "block";
                    found = true;
                } else {
                    card.style.display = "none";
                }
            });

            document.getElementById('emptyMessage').classList.toggle('hidden', found);
        });
    </script>

    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .animate-fadeIn {
            animation: fadeIn 0.2s ease-out;
        }
    </style>
@endsection
