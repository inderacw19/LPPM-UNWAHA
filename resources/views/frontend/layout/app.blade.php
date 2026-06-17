<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>LPPM - Portal Penelitian</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-800">

    @include('frontend.components.navbar')

    <main>
        @yield('content')
    </main>

    {{-- SCRIPT PER HALAMAN --}}
    @yield('scripts')

    {{-- TOAST SESSION --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            if (typeof AppNotify === "undefined") {
                console.log("AppNotify belum tersedia");
                return;
            }

            @if (session('success'))
                AppNotify.success(@json(session('success')));
            @endif

            @if (session('error'))
                AppNotify.error(@json(session('error')));
            @endif

            @if ($errors->any())
                AppNotify.error(@json($errors->first()));
            @endif
        });
    </script>
    @stack('scripts')
</body>

@if (session('success_number'))
    <script>
        document.addEventListener('DOMContentLoaded', async () => {

            await Swal.fire({
                icon: 'success',
                title: 'Pengajuan Berhasil',
                text: 'Proposal berhasil dikirim'
            });

            await Swal.fire({
                icon: 'info',
                title: 'Nomor Pengajuan',
                html: '<b>{{ session('success_number') }}</b>'
            });

            await Swal.fire({
                icon: 'warning',
                title: 'Penting',
                text: 'Simpan nomor pengajuan untuk tracking status.'
            });

        });
    </script>
@endif

</html>
