@extends(config('filament-blog.web.layout', 'layouts.main'))

@section('title', '#' . $tag->name . ' — ' . $blogTitle)

@section('styles')
    @include('filament-blog::blog._styles')
@endsection

@section('content')
<div class="fb fb-page">
    <header class="fb-header">
        <nav class="fb-breadcrumb">
            <a href="{{ route('filament-blog.web.index') }}">{{ $blogTitle }}</a>
            <span>&rsaquo;</span>
            <span>#{{ $tag->name }}</span>
        </nav>
        <h1>#{{ $tag->name }}</h1>
    </header>

    @include('filament-blog::blog._posts', ['empty' => 'No hay artículos con este tag todavía.'])
</div>
@endsection
