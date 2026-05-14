<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Tracking WNA</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@100..900&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Geist', sans-serif;
        }
    </style>
</head>

<body class="h-screen w-screen overflow-hidden">

    <div class="flex h-full w-full">

        <!-- LEFT SIDE -->
        <div class="hidden md:flex w-1/2 h-full flex-col justify-center items-center text-white
                    bg-gradient-to-br from-purple-500 to-purple-800 relative">

            <!-- overlay pattern -->
            <div class="absolute inset-0 opacity-20 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>

            <div class="relative z-10 text-center px-10">
                <p class="text-sm opacity-80 mb-2">Nice to see you again</p>
                <h1 class="text-5xl font-bold mb-4 tracking-wide">
                    WELCOME BACK
                </h1>
                <p class="text-sm opacity-80 max-w-sm mx-auto">
                    Sistem Tracking WNA membantu memonitor dan mengelola data warga negara asing secara efisien dan terintegrasi.
                </p>
            </div>
        </div>

        <!-- RIGHT SIDE -->
        <div class="w-full md:w-1/2 h-full flex items-center justify-center bg-white px-8">

            <div class="w-full max-w-md">

                <h2 class="text-3xl font-semibold text-purple-600 mb-2">
                    Login Account
                </h2>
                <p class="text-gray-400 text-sm mb-8">
                    Silakan masuk menggunakan akun Anda
                </p>

                <!-- ERROR -->
                @if(session('error'))
                    <div class="mb-4 p-3 rounded bg-red-100 text-red-700 text-sm">
                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.process') }}">
                    @csrf

                    <!-- EMAIL -->
                    <div class="mb-5">
                        <input type="email" name="email" value="{{ old('email') }}"
                            placeholder="Email"
                            class="w-full px-4 py-3 border-l-4 border-purple-500 bg-gray-100 rounded-lg outline-none focus:ring-2 focus:ring-purple-300
                            @error('email') border-red-500 @enderror"
                            required>

                        @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- PASSWORD -->
                    <div class="mb-5 relative">
                        <input type="password" id="password" name="password"
                            placeholder="Password"
                            class="w-full px-4 py-3 border-l-4 border-purple-500 bg-gray-100 rounded-lg outline-none focus:ring-2 focus:ring-purple-300
                            @error('password') border-red-500 @enderror"
                            required>

                        <button type="button" onclick="togglePassword()"
                            class="absolute right-3 top-3 text-gray-500">
                            <i id="eyeIcon" class="fas fa-eye"></i>
                        </button>

                        @error('password')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- REMEMBER -->
                    <div class="flex items-center justify-between text-sm mb-6">
                        <label class="flex items-center text-gray-600">
                            <input type="checkbox" name="remember" class="mr-2">
                            Keep me signed in
                        </label>
                        <a href="#" class="text-purple-500 hover:underline">
                            Lupa password?
                        </a>
                    </div>

                    <!-- BUTTON -->
                    <button type="submit"
                        class="w-full bg-purple-600 hover:bg-purple-700 active:bg-purple-800 text-white py-3 rounded-full font-semibold transition">
                        MASUK
                    </button>

                </form>

            </div>
        </div>

    </div>

    <!-- JS -->
    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('eyeIcon');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>

</body>
</html>
