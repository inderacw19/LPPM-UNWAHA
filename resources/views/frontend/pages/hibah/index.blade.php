@extends('frontend.layout.app')

@section('content')
    <div class="bg-gray-50 min-h-screen">

        {{-- HERO --}}
        <section class="hero-hki">
            <div class="max-w-7xl mx-auto px-6 py-16 text-center">
                <h1 class="text-4xl font-bold text-white mb-4">
                    Tracking Pengajuan Hibah Internal
                </h1>

                <p class="text-white text-lg max-w-2xl mx-auto">
                    Cek status pengajuan proposal hibah Anda secara online
                </p>
            </div>
        </section>

        {{-- SEARCH --}}
        <section class="max-w-4xl mx-auto px-6 -mt-10 mb-10">

            <div class="card-hki">

                <div class="card-title">
                    Cari Pengajuan
                </div>

                <form method="GET" action="#" class="flex flex-col md:flex-row gap-3">

                    <input type="text" name="number" class="form-input flex-1"
                        placeholder="Masukkan nomor pengajuan (contoh: HIBAH-2026-0001)" value="{{ request('number') }}">

                    <button class="btn-submit w-full md:w-auto">
                        Cari
                    </button>

                </form>

            </div>

        </section>

        {{-- RESULT --}}
        <section class="max-w-6xl mx-auto px-6 mb-14">

            @if (isset($submission) && $submission)
                {{-- STATUS CARD --}}
                <div class="card-hki mb-6">

                    <div class="flex justify-between items-center mb-4">

                        <div class="card-title">
                            {{ $submission->number }}
                        </div>

                        <span
                            class="
                        px-3 py-1 rounded-full text-sm font-semibold
                        @if ($submission->status == 'pending') bg-yellow-100 text-yellow-700
                        @elseif($submission->status == 'approved') bg-green-100 text-green-700
                        @elseif($submission->status == 'rejected') bg-red-100 text-red-700
                        @elseif($submission->status == 'revision') bg-blue-100 text-blue-700
                        @elseif($submission->status == 'published') bg-purple-100 text-purple-700 @endif
                    ">
                            {{ strtoupper($submission->status) }}
                        </span>

                    </div>

                    <div class="grid md:grid-cols-2 gap-5">

                        <div>
                            <label class="text-sm text-gray-500">Judul Proposal</label>
                            <div class="font-semibold">
                                {{ $submission->title }}
                            </div>
                        </div>

                        <div>
                            <label class="text-sm text-gray-500">Tahun</label>
                            <div class="font-semibold">
                                {{ $submission->year }}
                            </div>
                        </div>

                        <div>
                            <label class="text-sm text-gray-500">Tanggal Pengajuan</label>
                            <div class="font-semibold">
                                {{ $submission->submitted_at?->format('d M Y H:i') }}
                            </div>
                        </div>

                        <div>
                            <label class="text-sm text-gray-500">Status Publish</label>
                            <div class="font-semibold">
                                {{ $submission->published_at ? 'Sudah dipublish' : 'Belum dipublish' }}
                            </div>
                        </div>

                    </div>

                </div>

                {{-- TIM PENELITI --}}
                <div class="card-hki mb-6">

                    <div class="card-title">
                        Tim Peneliti
                    </div>

                    <div class="space-y-3">

                        @foreach ($submission->members as $member)
                            <div class="flex justify-between items-center border-b pb-2">

                                <div>
                                    <div class="font-semibold">
                                        {{ $member->name }}
                                    </div>

                                    <div class="text-sm text-gray-500">
                                        {{ ucfirst($member->role) }}
                                        • {{ ucfirst($member->member_type) }}
                                    </div>
                                </div>

                                <div class="text-sm text-gray-600 text-right">

                                    @if ($member->faculty)
                                        <div>{{ $member->faculty }}</div>
                                    @endif

                                    @if ($member->study_program)
                                        <div>{{ $member->study_program }}</div>
                                    @endif

                                </div>

                            </div>
                        @endforeach

                    </div>

                </div>

            @elseif(request('number'))
                <div class="card-hki text-center text-gray-600">
                    Data pengajuan tidak ditemukan
                </div>
            @else
                <div class="card-hki text-center text-gray-600">
                    Masukkan nomor pengajuan untuk melakukan tracking
                </div>
            @endif

        </section>

    </div>

    @include('frontend.components.footer')
@endsection
