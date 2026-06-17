<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - LPPM Unwaha</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    @vite('resources/css/app.css')

    <link rel="stylesheet" href="{{ asset('css/login.css') }}">

</head>

<body class="login-body">

    <!-- BACKGROUND SHAPES -->
    <div class="shape shape1"></div>
    <div class="shape shape2"></div>
    <div class="shape shape3"></div>


    <div class="login-container">

        <div class="login-card">

            <!-- HEADER -->
            <div class="login-header">

                <h2>LPPM UNWAHA</h2>

                <p>
                    Sistem Informasi Penelitian & Pengabdian
                </p>

            </div>


            <!-- SESSION STATUS -->
            <x-auth-session-status class="mb-4 text-green-600 text-sm text-center" :status="session('status')" />


            <!-- FORM -->
            <form method="POST" action="{{ route('login') }}">
                @csrf


                <!-- EMAIL -->
                <div class="input-group">

                    <i class="bi bi-envelope"></i>

                    <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Email"
                        required autofocus autocomplete="username">

                </div>

                <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500 text-sm" />


                <!-- PASSWORD -->
                <div class="input-group">

                    <i class="bi bi-lock"></i>

                    <input id="password" type="password" name="password" placeholder="Password" required
                        autocomplete="current-password">

                </div>

                <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500 text-sm" />


                <!-- OPTIONS -->
                <div class="login-options">

                    <label>
                        <input id="remember_me" type="checkbox" name="remember">
                        Ingat saya
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}">
                            Lupa Password?
                        </a>
                    @endif

                </div>


                <!-- BUTTON -->
                <button type="submit" class="login-btn">

                    <i class="bi bi-box-arrow-in-right"></i>

                    Login

                </button>

            </form>


            <!-- FOOTER -->
            <div class="login-footer">

                © {{ date('Y') }} LPPM Universitas Wahab Hasbullah

            </div>

        </div>

    </div>

</body>

</html>
