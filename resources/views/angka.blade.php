<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Simpan Angka</title>
</head>

<body class="h-screen w-screen bg-gray-900 flex flex-col items-center pb-4">
    <!-- Header -->
    <header class="w-full bg-gray-200 p-4">
        Simpan Angka
    </header>

    <!-- Form -->
    <form action="{{ route('angka.simpan') }}" method="POST" class="p-4 flex justify-center">
        @csrf
        <div class="flex flex-col items-center w-full max-w-md">
            <label for="angka" class="text-white">Masukan Angka yang akan disimpan</label>
            <input type="number" name="angka" min="0"
                class="bg-white p-2 w-full focus:outline-none rounded-lg mt-2">
            <button type="submit"
                class="bg-blue-500 p-3 w-full rounded-lg text-white mt-3 hover:bg-blue-600">simpan</button>
        </div>
    </form>

    <!-- List Section -->
    <div class="flex-1 overflow-y-auto px-4 sm:px-6 lg:max-w-4xl w-full">
        @php
            $no = 1;
        @endphp

        @forelse ($angkadata as $num)
            <div class="p-4 bg-white grid grid-cols-3 rounded-lg mt-3 shadow">
                <div>{{ $no++ }}</div>
                <div>{{ $num->angka }}</div>
                <div>{{ $num->tanggal }}</div>
            </div>
        @empty
            <p class="text-white text-center mt-5">Belum ada data</p>
        @endforelse
    </div>

    <a href="{{ route('dashboard') }}" class="bg-blue-500 p-4 mt-5 text-white rounded-lg">Kembali</a>
</body>

</html>
