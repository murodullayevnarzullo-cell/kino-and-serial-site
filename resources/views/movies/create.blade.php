@extends('layouts.app')

@section('content')
    <h1 class="text-3xl font-bold mb-6 text-gray-700">Yangi Kino Qo‘shish</h1>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('movies.store') }}" method="POST" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
        @csrf
        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Nomi</label>
            <input type="text" name="title" value="{{ old('title') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Tavsif</label>
            <textarea name="description" rows="4" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700">{{ old('description') }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Yili</label>
            <input type="number" name="year" value="{{ old('year') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Turi</label>
            <select name="type" class="shadow border rounded w-full py-2 px-3 text-gray-700">
                <option value="kino" {{ old('type')=='kino' ? 'selected' : '' }}>Kino</option>
                <option value="serial" {{ old('type')=='serial' ? 'selected' : '' }}>Serial</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Til</label>
            <select name="language_id" class="shadow border rounded w-full py-2 px-3 text-gray-700">
                <option value="">Tanlash</option>
                @foreach($languages as $lang)
                    <option value="{{ $lang->id }}" {{ old('language_id') == $lang->id ? 'selected' : '' }}>{{ $lang->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Janrlar</label>
            <div class="flex flex-wrap gap-2">
                @foreach($categories as $category)
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="categories[]" value="{{ $category->id }}" class="form-checkbox" {{ (is_array(old('categories')) && in_array($category->id, old('categories'))) ? 'checked' : '' }}>
                        <span class="ml-2">{{ $category->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Video Link</label>
            <input type="url" name="video_link" value="{{ old('video_link') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" placeholder="https://youtube.com/...">
        </div>

        <div class="flex items-center justify-between">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Saqlash
            </button>
            <a href="{{ route('movies.index') }}" class="inline-block bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded">Bekor qilish</a>
        </div>
    </form>
@endsection
