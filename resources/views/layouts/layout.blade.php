@vite(['resources/css/app.css', 'resources/js/app.js'])

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
    <title>AlumTrack</title>
</head>

<body>
    <main class="flex h-full overflow-auto">
        @include('components.sidebar')
        <div class="w-[80%] bg-slate-100">
            @include('components.topbar')

            <div class="p-6">
                @yield('content')
            </div>
        </div>
    </main>
</body>

@yield('script')

</html>