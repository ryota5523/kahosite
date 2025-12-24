@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <nav>
        <h1 class="inline-block relative text-xl font-Marcellus tracking-widest before:absolute before:left-0 before:top-1/2 before:w-8 before:h-[2px] before:bg-black before:content-['']">
            <span class="pl-10">
                NEWS
            </span> 
        </h1>
    </nav>
    @if(isset($error))
        <div class="alert alert-danger">
            {{ $error }}
        </div>
    @endif

    <div class="news-card mt-8 ml-6 lg:my-auto">
        @if(count($news) > 0)
            @foreach($news as $item)
                <div class="news-item">
                    <div class="news-date">{{ $item['date'] }}</div>
                    <div class="news-category text-yellow-600">{{ $item['category'] }}</div>
                    <a href="{{ $item['url'] }}" class="news-title news-link" target="_blank">
                        {{ $item['title'] }}
                    </a>
                </div>
            @endforeach
        @else
            <div class="text-muted">現在、ニュース情報はありません。</div>
        @endif
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection
