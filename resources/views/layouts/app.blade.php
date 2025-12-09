<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rollo of Love</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white overflow-x-hidden">

    <!-- REMOVE default container padding from Jetstream -->
    <div class="min-h-screen w-full m-0 p-0">

        <!-- SLOT -->
        @yield('content')

    </div>

</body>
</html>
