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
    <!-- used for side nav bar for smaller screens -->
    <div id="backdrop" class="fixed inset-0 bg-black/50 z-30 opacity-0 transition pointer-events-none duration-300"></div>

    <main class="flex h-screen overflow-hidden">
        @include('components.sidebar')
        <div class="w-full md:w-[80%] bg-slate-100 overflow-y-auto">
            @include('components.topbar')

            <div class="p-6">
                @yield('content')
            </div>
        </div>
    </main>
</body>

@yield('script')

<script>
    $(document).ready(function () {
        $('#sidebar-toggle, #backdrop').click(function () {
            $('#sidebar').toggleClass('-translate-x-full');
            $('#backdrop').toggleClass('opacity-0 pointer-events-none');
        });
    });
</script>

</html>