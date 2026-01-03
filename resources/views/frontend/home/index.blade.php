@extends('layouts.app')

@section('title', 'Главная - ' . config('app.name'))
@section('description', 'Современное портфолио и блог разработчика')

@section('content')
<div class="container">
    <!-- Hero Section -->
    <section style="padding: 40px 0; background: linear-gradient(135deg, #eff6ff 0%, #e0e7ff 100%);">
        <div class="container">
            <div style="max-width: 800px; margin: 0 auto; text-align: center;">
                <h1 style="font-size: 2.5rem; font-weight: bold; margin-bottom: 20px; color: #1f2937;">
                    Создаю <span style="color: #3b82f6;">цифровые продукты</span> которые вдохновляют
                </h1>
                <p style="font-size: 1.25rem; color: #6b7280; margin-bottom: 30px;">
                    Full-stack разработчик с фокусом на создание современных веб-приложений и пользовательских интерфейсов
                </p>
                <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 15px;">
                    <a href="{{ route('portfolio.index') }}" 
                       style="padding: 12px 24px; background: #3b82f6; color: white; font-weight: 600; border-radius: 8px; text-decoration: none; display: inline-block;">
                        Посмотреть проекты
                    </a>
                    <a href="{{ route('contact.index') }}" 
                       style="padding: 12px 24px; background: white; color: #3b82f6; font-weight: 600; border-radius: 8px; border: 2px solid #3b82f6; text-decoration: none; display: inline-block;">
                        Связаться со мной
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Projects -->
    @if(isset($featuredProjects) && count($featuredProjects) > 0)
    <section style="padding: 60px 0; background: white;">
        <div class="container">
            <div style="text-align: center; margin-bottom: 40px;">
                <h2 style="font-size: 2rem; font-weight: bold; margin-bottom: 15px; color: #1f2937;">Избранные проекты</h2>
                <p style="color: #6b7280; max-width: 600px; margin: 0 auto;">Некоторые из моих последних работ, которыми я особенно горжусь</p>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
                @foreach($featuredProjects as $project)
                <div style="background: #f9fafb; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    <div style="height: 200px; overflow: hidden;">
                        <div style="width: 100%; height: 100%; background: #dbeafe; display: flex; align-items: center; justify-content: center; color: #3b82f6;">
                            <i class="fas fa-briefcase" style="font-size: 48px;"></i>
                        </div>
                    </div>
                    <div style="padding: 20px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                            <span style="padding: 4px 12px; background: #dbeafe; color: #3b82f6; border-radius: 20px; font-size: 0.875rem; font-weight: 500;">
                                {{ $project->category_name ?? 'Проект' }}
                            </span>
                        </div>
                        <h3 style="font-size: 1.25rem; font-weight: bold; margin-bottom: 10px; color: #1f2937;">{{ $project->title }}</h3>
                        <p style="color: #6b7280; margin-bottom: 15px; line-height: 1.5;">{{ Str::limit($project->description, 100) }}</p>
                        <a href="{{ route('portfolio.show', $project->slug) }}" 
                           style="color: #3b82f6; font-weight: 500; text-decoration: none;">
                            Подробнее <i class="fas fa-arrow-right" style="margin-left: 5px;"></i>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
            
            <div style="text-align: center; margin-top: 40px;">
                <a href="{{ route('portfolio.index') }}" 
                   style="padding: 12px 24px; border: 2px solid #3b82f6; color: #3b82f6; font-weight: 600; border-radius: 8px; text-decoration: none; display: inline-block;">
                    Все проекты
                    <i class="fas fa-arrow-right" style="margin-left: 8px;"></i>
                </a>
            </div>
        </div>
    </section>
    @endif

    <!-- Latest Posts -->
    @if(isset($latestPosts) && count($latestPosts) > 0)
    <section style="padding: 60px 0; background: #f9fafb;">
        <div class="container">
            <div style="text-align: center; margin-bottom: 40px;">
                <h2 style="font-size: 2rem; font-weight: bold; margin-bottom: 15px; color: #1f2937;">Последние статьи</h2>
                <p style="color: #6b7280; max-width: 600px; margin: 0 auto;">Мысли, идеи и уроки из мира веб-разработки</p>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
                @foreach($latestPosts as $post)
                <article style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    <div style="height: 200px; overflow: hidden; background: #f3e8ff; display: flex; align-items: center; justify-content: center; color: #8b5cf6;">
                        <i class="fas fa-newspaper" style="font-size: 48px;"></i>
                    </div>
                    <div style="padding: 20px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                            <span style="color: #6b7280; font-size: 0.875rem;">
                                <i class="far fa-calendar" style="margin-right: 5px;"></i>
                                {{ \Carbon\Carbon::parse($post->created_at)->format('d.m.Y') }}
                            </span>
                            <span style="padding: 4px 12px; background: #f3e8ff; color: #8b5cf6; border-radius: 20px; font-size: 0.875rem; font-weight: 500;">
                                {{ $post->category_name ?? 'Статья' }}
                            </span>
                        </div>
                        <h3 style="font-size: 1.25rem; font-weight: bold; margin-bottom: 10px; color: #1f2937;">
                            <a href="{{ route('blog.show', $post->slug) }}" style="color: inherit; text-decoration: none;">{{ $post->title }}</a>
                        </h3>
                        <p style="color: #6b7280; margin-bottom: 15px; line-height: 1.5;">{{ Str::limit(strip_tags($post->content), 120) }}</p>
                        <a href="{{ route('blog.show', $post->slug) }}" 
                           style="color: #6b7280; font-weight: 500; text-decoration: none;">
                            Читать далее
                            <i class="fas fa-arrow-right" style="margin-left: 5px;"></i>
                        </a>
                    </div>
                </article>
                @endforeach
            </div>
            
            <div style="text-align: center; margin-top: 40px;">
                <a href="{{ route('blog.index') }}" 
                   style="padding: 12px 24px; background: #8b5cf6; color: white; font-weight: 600; border-radius: 8px; text-decoration: none; display: inline-block;">
                    Все статьи
                    <i class="fas fa-book-open" style="margin-left: 8px;"></i>
                </a>
            </div>
        </div>
    </section>
    @endif

    <!-- CTA Section -->
    <section style="padding: 60px 0; background: linear-gradient(135deg, #3b82f6 0%, #6366f1 100%);">
        <div class="container" style="text-align: center;">
            <h2 style="font-size: 2rem; font-weight: bold; margin-bottom: 20px; color: white;">Готовы начать проект?</h2>
            <p style="font-size: 1.25rem; color: #bfdbfe; margin-bottom: 30px; max-width: 600px; margin-left: auto; margin-right: auto;">
                Давайте создадим что-то удивительное вместе. Свяжитесь со мной для обсуждения ваших идей.
            </p>
            <a href="{{ route('contact.index') }}" 
               style="padding: 16px 32px; background: white; color: #3b82f6; font-weight: bold; border-radius: 8px; text-decoration: none; display: inline-flex; align-items: center;">
                <i class="fas fa-paper-plane" style="margin-right: 12px;"></i>
                Начать разговор
            </a>
        </div>
    </section>
</div>
@endsection
