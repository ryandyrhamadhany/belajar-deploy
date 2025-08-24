<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Dashboard</title>
</head>

<body>
    <div class="h-screen w-screen bg-gray-900 flex flex-col items-center">
        <header class="w-full bg-gray-100 p-4">
            Selamat Datang
        </header>

        <a href="{{ route('angka.index') }}" class="bg-blue-500 p-4 text-white mt-5 rounded-lg">Getting Started</a>
    </div>
</body>

</html>
