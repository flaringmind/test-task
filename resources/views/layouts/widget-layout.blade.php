<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Обратная связь</title>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/widget.js'])
</head>

<body class="bg-white flex items-center justify-center min-h-screen">

    <div class="w-full max-w-md p-6">
        {{ $slot }}
    </div>

</body>
</html>
