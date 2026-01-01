<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Blog' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.4.1/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-white min-h-screen flex flex-col justify-center">
    <div class="w-full max-w-md mx-auto mt-12 p-8 border border-gray-200 bg-white rounded-lg">
        {{ $slot }}
    </div>
</body>
</html> 