<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>C22 Kino va Seriallar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
</head>
<body class="bg-gray-50 font-roboto min-h-screen flex flex-col">

<!-- Navbar -->
<nav class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white shadow-md">
    <div class="container mx-auto px-4 py-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4 md:gap-0">
        <a href="{{ route('movies.index') }}" class="font-bold text-2xl hover:text-yellow-300 transition">C22 Kino & Seriallar</a>

        <div class="flex flex-col md:flex-row md:items-center md:gap-2 w-full md:w-auto">
            <form action="{{ route('movies.index') }}" method="GET" class="flex flex-col md:flex-row gap-2 w-full md:w-auto">
                <input type="text" name="search" placeholder="Qidirish..." value="{{ request('search') }}" class="px-2 py-1 rounded text-black w-full md:w-auto">
                <select name="category" class="px-2 py-1 rounded text-black w-full md:w-auto">
                    <option value="">Janr</option>
                    @foreach($categories ?? [] as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                <select name="language" class="px-2 py-1 rounded text-black w-full md:w-auto">
                    <option value="">Til</option>
                    @foreach($languages ?? [] as $language)
                        <option value="{{ $language->id }}" {{ request('language') == $language->id ? 'selected' : '' }}>
                            {{ $language->name }}
                        </option>
                    @endforeach
                </select>
                <select name="type" class="px-2 py-1 rounded text-black w-full md:w-auto">
                    <option value="">Turi</option>
                    <option value="kino" {{ request('type') == 'kino' ? 'selected' : '' }}>Kino</option>
                    <option value="serial" {{ request('type') == 'serial' ? 'selected' : '' }}>Serial</option>
                </select>
                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded w-full md:w-auto transition">Qidirish</button>
            </form>
            <a href="{{ route('movies.create') }}" class="bg-yellow-400 hover:bg-yellow-500 text-black px-3 py-1 rounded mt-2 md:mt-0 transition">Kino Qo‘shish</a>
        </div>
    </div>
</nav>

<!-- Content -->
<main class="container mx-auto px-4 py-6 flex-1">
    @yield('content')
</main>

<!-- Footer -->
<footer class="bg-blue-600 text-white text-center py-4 mt-6">
    &copy; {{ date('Y') }} C22 Kino va Seriallar. Barcha huquqlar himoyalangan.
</footer>

</body>
</html>
