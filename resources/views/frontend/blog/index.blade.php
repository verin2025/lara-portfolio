@extends('layouts.app')

@section('title', 'Блог - ' . config('app.name'))
@section('description', 'Статьи и новости о веб-разработке и дизайне')

@section('content')
<div class="container" style="padding: 40px 0;">
    <div style="max-width: 1200px; margin: 0 auto;">
        <!-- Page Header -->
        <div style="text-align: center; margin-bottom: 50px;">
            <h1 style="font-size: 2.5rem; font-weight: bold; margin-bottom: 15px; color: #1f2937;">Блог</h1>
            <p style="color: #6b7280; max-width: 600px; margin: 0 auto;">
                Мысли, идеи и уроки из мира веб-разработки, дизайна и технологий
            </p>
        </div>

        <div style="display: flex; flex-wrap: wrap; gap: 40px;">
            <!-- Main Content -->
            <div style="flex: 3; min-width: 300px;">
                @if(count($posts) > 0)
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 30px;">
                    @foreach($posts as $post)
                    <article style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                        <div style="height: 200px; overflow: hidden; background: linear-gradient(135deg, #e0e7ff 0%, #f3e8ff 100%); display: flex; align-items: center; justify-content: center; color: #7c3aed;">
                            <i class="fas fa-newspaper" style="font-size: 60px;"></i>
                        </div>
                        <div style="padding: 25px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                                <span style="color: #6b7280; font-size: 0.875rem;">
                                    <i class="far fa-calendar" style="margin-right: 5px;"></i>
                                    {{ \Carbon\Carbon::parse($post->created_at)->format('d.m.Y') }}
                                </span>
                                <span style="padding: 4px 12px; background: #f3e8ff; color: #8b5cf6; border-radius: 20px; font-size: 0.875rem; font-weight: 500;">
                                    {{ $post->category_name ?? 'Статья' }}
                                </span>
                            </div>
                            <h3 style="font-size: 1.25rem; font-weight: bold; margin-bottom: 12px; color: #1f2937; line-height: 1.3;">
                                <a href="{{ route('blog.show', $post->slug) }}" style="color: inherit; text-decoration: none;">{{ $post->title }}</a>
                            </h3>
                            <p style="color: #6b7280; margin-bottom: 20px; line-height: 1.5;">
                                {{ Str::limit(strip_tags($post->content), 150) }}
                            </p>
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <a href="{{ route('blog.show', $post->slug) }}" 
                                   style="color: #3b82f6; font-weight: 500; text-decoration: none;">
                                    Читать далее
                                    <i class="fas fa-arrow-right" style="margin-left: 8px;"></i>
                                </a>
                                <span style="color: #9ca3af; font-size: 0.875rem;">
                                    <i class="far fa-eye" style="margin-right: 4px;"></i>
                                    {{ $post->views }}
                                </span>
                            </div>
                        </div>
                    </article>
                    @endforeach
                </div>
                @else
                <div style="text-align: center; padding: 60px 20px;">
                    <i class="fas fa-newspaper" style="font-size: 64px; color: #d1d5db; margin-bottom: 20px;"></i>
                    <h3 style="color: #6b7280; margin-bottom: 15px;">Пока нет статей</h3>
                    <p style="color: #9ca3af;">Скоро здесь появятся интересные материалы</p>
                </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div style="flex: 1; min-width: 250px;">
                <!-- Categories -->
                <div style="background: white; border-radius: 12px; padding: 25px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); margin-bottom: 30px;">
                    <h3 style="font-size: 1.25rem; font-weight: bold; margin-bottom: 20px; color: #1f2937; padding-bottom: 10px; border-bottom: 2px solid #f3f4f6;">
                        <i class="fas fa-tags" style="margin-right: 10px; color: #8b5cf6;"></i>
                        Категории
                    </h3>
                    <ul style="list-style: none; padding: 0; margin: 0;">
                        @foreach($categories as $category)
                        <li style="margin-bottom: 12px;">
                            <a href="#" style="display: flex; align-items: center; color: #6b7280; text-decoration: none; padding: 8px 12px; border-radius: 6px; transition: background 0.2s;">
                                <i class="fas fa-folder" style="margin-right: 10px; color: #8b5cf6;"></i>
                                {{ $category->name }}
                                <span style="margin-left: auto; background: #f3f4f6; color: #6b7280; padding: 2px 8px; border-radius: 12px; font-size: 0.75rem;">
                                    {{ DB::table('posts')->where('category_id', $category->id)->where('status', 'published')->count() }}
                                </span>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Recent Posts -->
                @php
                    $recentPosts = DB::table('posts')
                        ->where('status', 'published')
                        ->orderBy('created_at', 'desc')
                        ->take(5)
                        ->get();
                @endphp
                
                @if(count($recentPosts) > 0)
                <div style="background: white; border-radius: 12px; padding: 25px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    <h3 style="font-size: 1.25rem; font-weight: bold; margin-bottom: 20px; color: #1f2937; padding-bottom: 10px; border-bottom: 2px solid #f3f4f6;">
                        <i class="fas fa-history" style="margin-right: 10px; color: #10b981;"></i>
                        Недавние статьи
                    </h3>
                    <ul style="list-style: none; padding: 0; margin: 0;">
                        @foreach($recentPosts as $recentPost)
                        <li style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #f3f4f6;">
                            <a href="{{ route('blog.show', $recentPost->slug) }}" style="color: #1f2937; text-decoration: none;">
                                <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 5px;">
                                    {{ \Carbon\Carbon::parse($recentPost->created_at)->format('d.m.Y') }}
                                </div>
                                <div style="font-weight: 500; line-height: 1.4;">
                                    {{ Str::limit($recentPost->title, 50) }}
                                </div>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection