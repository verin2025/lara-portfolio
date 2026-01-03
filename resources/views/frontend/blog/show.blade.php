@extends('layouts.app')

@section('title', $post->title . ' - ' . config('app.name'))
@section('description', Str::limit(strip_tags($post->content), 160))

@section('content')
<div class="container" style="padding: 40px 0;">
    <div style="max-width: 800px; margin: 0 auto;">
        <!-- Breadcrumbs -->
        <nav style="margin-bottom: 30px;">
            <ol style="display: flex; list-style: none; padding: 0; margin: 0; color: #6b7280; font-size: 0.875rem;">
                <li><a href="{{ route('home') }}" style="color: #3b82f6; text-decoration: none;">Главная</a></li>
                <li style="margin: 0 10px;">/</li>
                <li><a href="{{ route('blog.index') }}" style="color: #3b82f6; text-decoration: none;">Блог</a></li>
                <li style="margin: 0 10px;">/</li>
                <li style="color: #9ca3af;">{{ $post->category_name ?? 'Статья' }}</li>
            </ol>
        </nav>

        <!-- Article Header -->
        <header style="margin-bottom: 40px;">
            <div style="margin-bottom: 20px;">
                <span style="display: inline-block; padding: 6px 16px; background: #f3e8ff; color: #8b5cf6; border-radius: 20px; font-size: 0.875rem; font-weight: 500;">
                    {{ $post->category_name ?? 'Статья' }}
                </span>
            </div>
            
            <h1 style="font-size: 2.5rem; font-weight: bold; margin-bottom: 20px; color: #1f2937; line-height: 1.2;">
                {{ $post->title }}
            </h1>
            
            <div style="display: flex; align-items: center; color: #6b7280; font-size: 0.875rem;">
                <div style="display: flex; align-items: center; margin-right: 20px;">
                    <i class="far fa-calendar" style="margin-right: 6px;"></i>
                    {{ \Carbon\Carbon::parse($post->created_at)->format('d.m.Y') }}
                </div>
                <div style="display: flex; align-items: center;">
                    <i class="far fa-eye" style="margin-right: 6px;"></i>
                    {{ $post->views }} просмотров
                </div>
            </div>
        </header>

        <!-- Article Content -->
        <article style="background: white; border-radius: 12px; padding: 40px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); margin-bottom: 50px;">
            @if($post->image)
            <div style="margin-bottom: 30px;">
                <div style="height: 400px; overflow: hidden; border-radius: 8px; background: linear-gradient(135deg, #e0e7ff 0%, #f3e8ff 100%); display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-image" style="font-size: 80px; color: #7c3aed;"></i>
                </div>
                @if($post->excerpt)
                <p style="color: #6b7280; font-style: italic; margin-top: 15px; padding: 15px; background: #f9fafb; border-left: 3px solid #8b5cf6;">
                    {{ $post->excerpt }}
                </p>
                @endif
            </div>
            @endif

            <div style="line-height: 1.8; color: #374151;">
                {!! $post->content !!}
            </div>
        </article>

        <!-- Related Posts -->
        @if(count($relatedPosts) > 0)
        <section style="margin-bottom: 60px;">
            <h2 style="font-size: 1.75rem; font-weight: bold; margin-bottom: 30px; color: #1f2937; padding-bottom: 15px; border-bottom: 2px solid #f3f4f6;">
                Похожие статьи
            </h2>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 25px;">
                @foreach($relatedPosts as $relatedPost)
                <div style="background: white; border-radius: 8px; padding: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    <h3 style="font-size: 1.125rem; font-weight: 600; margin-bottom: 10px; line-height: 1.4;">
                        <a href="{{ route('blog.show', $relatedPost->slug) }}" style="color: inherit; text-decoration: none;">
                            {{ Str::limit($relatedPost->title, 60) }}
                        </a>
                    </h3>
                    <div style="color: #6b7280; font-size: 0.875rem; margin-bottom: 15px;">
                        {{ \Carbon\Carbon::parse($relatedPost->created_at)->format('d.m.Y') }}
                    </div>
                    <a href="{{ route('blog.show', $relatedPost->slug) }}" 
                       style="color: #3b82f6; font-size: 0.875rem; font-weight: 500; text-decoration: none;">
                        Читать
                        <i class="fas fa-arrow-right" style="margin-left: 5px;"></i>
                    </a>
                </div>
                @endforeach
            </div>
        </section>
        @endif

        <!-- Back to Blog -->
        <div style="text-align: center;">
            <a href="{{ route('blog.index') }}" 
               style="display: inline-flex; align-items: center; padding: 12px 24px; background: white; color: #3b82f6; border: 2px solid #3b82f6; border-radius: 8px; font-weight: 600; text-decoration: none; transition: all 0.2s;">
                <i class="fas fa-arrow-left" style="margin-right: 10px;"></i>
                Вернуться к списку статей
            </a>
        </div>
    </div>
</div>
@endsection