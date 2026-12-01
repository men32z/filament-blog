@extends(config('filament-blog.web.layout', 'layouts.main'))

@section('title', $category->name . ' — ' . $blogTitle)

@section('styles')
    @include('filament-blog::blog._styles')
@endsection

@section('content')
<div class="fb fb-page">
    <header class="fb-header">
        <nav class="fb-breadcrumb">
            <a href="{{ route('filament-blog.web.index') }}">{{ $blogTitle }}</a>
            <span>&rsaquo;</span>
            <span>{{ $category->name }}</span>
        </nav>
        <h1>{{ $category->name }}</h1>
        @if ($category->description)
            <p>{{ $category->description }}</p>
        @endif
    </header>

    @include('filament-blog::blog._posts', ['empty' => 'No hay artículos en esta categoría todavía.'])
</div>
@endsection
