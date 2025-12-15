@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto bg-gradient-to-r from-purple-50 to-white shadow-xl rounded-xl overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-indigo-600 to-blue-500 p-6 text-white">
            <h1 class="text-4xl font-extrabold mb-2 drop-shadow-lg">{{ $movie->title }}</h1>
            <p class="text-gray-200">
                <strong>Turi:</strong> {{ ucfirst($movie->type) }} |
                <strong>Til:</strong> {{ $movie->language->name ?? '-' }} |
                <strong>Yili:</strong> {{ $movie->year ?? '-' }}
            </p>
        </div>

        <!-- Content -->
        <div class="p-6 space-y-4">
            <!-- Janrlar -->
            <div>
                <strong class="text-gray-700">Janrlar:</strong>
                <div class="flex flex-wrap gap-2 mt-1">
                    @foreach($movie->categories as $cat)
                        <span class="inline-block bg-purple-200 text-purple-800 px-3 py-1 rounded-full text-sm font-medium shadow-sm hover:bg-purple-300 transition">
                            {{ $cat->name }}
                        </span>
                    @endforeach
                </div>
            </div>

            <!-- Tavsif -->
            <div>
                <p class="text-gray-700 text-lg leading-relaxed">{{ $movie->description }}</p>
            </div>

            <!-- YouTube Video -->
            @if($movie->video_link)
                @php
                    // YouTube linkini embed formatiga o'zgartirish
                    if (str_contains($movie->video_link, 'youtu.be')) {
                        $videoId = last(explode('/', $movie->video_link));
                        $embedLink = "https://www.youtube.com/embed/" . $videoId;
                    } elseif (str_contains($movie->video_link, 'watch?v=')) {
                        $embedLink = str_replace('watch?v=', 'embed/', $movie->video_link);
                    } else {
                        $embedLink = $movie->video_link;
                    }
                @endphp

                <div class="mt-4 aspect-video">
                    <iframe class="w-full h-full rounded-lg shadow-lg"
                            src="{{ $embedLink }}"
                            title="{{ $movie->title }}"
                            frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen>
                    </iframe>
                </div>
            @endif

            <!-- Back button -->
            <div class="mt-6">
                <a href="{{ route('movies.index') }}" class="inline-block bg-gray-600 hover:bg-gray-700 text-white font-semibold px-6 py-2 rounded-lg shadow-md transition">
                    Orqaga
                </a>
            </div>
        </div>
    </div>
@endsection
