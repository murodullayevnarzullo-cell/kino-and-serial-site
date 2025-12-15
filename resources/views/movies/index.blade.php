@extends('layouts.app')

@section('content')
    <h1 class="text-3xl font-bold mb-6 text-gray-700">Kinolar va Seriallar</h1>

    @if($movies->count())
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            @foreach($movies as $movie)
                <div class="bg-white shadow-lg rounded-lg overflow-hidden hover:shadow-2xl transition duration-300">
                    <div class="p-4">
                        <h2 class="text-xl font-semibold mb-2 text-blue-700">{{ $movie->title }}</h2>
                        <p class="text-gray-600 mb-1"><strong>Turi:</strong> {{ ucfirst($movie->type) }}</p>
                        <p class="text-gray-600 mb-1"><strong>Til:</strong> {{ $movie->language->name ?? '-' }}</p>
                        <p class="text-gray-600 mb-1"><strong>Janr:</strong>
                            @foreach($movie->categories as $cat)
                                <span class="inline-block bg-purple-200 text-purple-800 px-2 py-0.5 rounded-full text-xs mr-1">{{ $cat->name }}</span>
                            @endforeach
                        </p>
                        <a href="{{ route('movies.show', $movie->id) }}" class="inline-block mt-3 bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded">Ko‘rish</a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $movies->withQueryString()->links() }}
        </div>
    @else
        <p class="text-gray-500">Hech qanday kino yoki serial topilmadi.</p>
    @endif

@endsection
