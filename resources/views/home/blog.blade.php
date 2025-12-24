@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8 text-center">日向坂46 ブログ一覧</h1>

    @if(isset($error))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ $error }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @if(count($blogs) > 0)
            @foreach($blogs as $blog)
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                    @if($blog->image)
                        <div class="relative h-48 overflow-hidden">
                            <img src="{{ $blog->image }}" alt="{{ $blog->title }}" class="object-cover w-full h-full transform hover:scale-105 transition-transform duration-300">
                        </div>
                    @endif
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm text-gray-500">{{ $blog->date }}</span>
                        </div>
                        <h2 class="text-xl font-semibold mb-3 text-gray-800 hover:text-blue-600 transition-colors duration-300">
                            <a href="{{ $blog->url }}" target="_blank" class="block">
                                {{ $blog->title }}
                            </a>
                        </h2>
                        <p class="text-gray-600 line-clamp-3">{{ $blog->content }}</p>
                    </div>
                </div>
            @endforeach
        @else
            <div class="col-span-full text-center py-12">
                <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">現在、ブログ情報はありません。</span>
                </div>
            </div>
        @endif
    </div>

    <div class="mt-8">
        <div class="flex justify-center">
            {{ $blogs->links('pagination::tailwind') }}
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection
