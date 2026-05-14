<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Tracking WNA' }}</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@100..900&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Geist', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-100">

    <!-- HEADER -->
    @include('components.header')

    <div class="flex pt-16">

        <!-- SIDEBAR (FIX) -->
        @include('components.sidebar')

        <!-- MAIN WRAPPER -->
        <div class="flex-1 ml-64 flex flex-col min-h-screen">

            <!-- CONTENT -->
            <main class="flex-1 p-6">
                @yield('content')
            </main>

            <!-- FOOTER -->
            @include('components.footer')

        </div>

    </div>

</body>
</html>