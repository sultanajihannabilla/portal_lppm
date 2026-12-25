<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin LPPM</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <div class="max-w-4xl mx-auto p-4">
        @if (session('pesan'))
            <p class="bg-green-100 p-2 mb-3">{{ session('pesan') }}</p>
        @endif
        @if ($errors->any())
            <p class="bg-red-100 p-2 mb-3">{{ $errors->first() }}</p>
        @endif
        @yield('content')
    </div>
</body>
</html>