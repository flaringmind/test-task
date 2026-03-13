<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css', 'resources/js/widget.js'])
    <title>Обратная связь</title>
</head>

<body class="bg-white flex items-center justify-center min-h-screen">

    <div class="w-full max-w-md p-6">
        {{ $slot }}
    </div>

</body>
</html>
