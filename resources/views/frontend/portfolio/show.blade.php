@extends('layouts.app')

@section('title', $project->title . ' - ' . config('app.name'))
@section('description', Str::limit($project->description, 160))

@section('content')
<div class="container" style="padding: 40px 0;">
    <div style="max-width: 1000px; margin: 0 auto;">
        <!-- Breadcrumbs -->
        <nav style="margin-bottom: 30px;">
            <ol style="display: flex; list-style: none; padding: 0; margin: 0; color: #6b7280; font-size: 0.875rem;">
                <li><a href="{{ route('home') }}" style="color: #3b82f6; text-decoration: none;">Главная</a></li>
                <li style="margin: 0 10px;">/</li>
                <li><a href="{{ route('portfolio.index') }}" style="color: #3b82f6; text-decoration: none;">Портфолио</a></li>
                <li style="margin: 0 10px;">/</li>
                <li style="color: #9ca3af;">{{ $project->category_name ?? 'Проект' }}</li>
            </ol>
        </nav>

        <!-- Project Header -->
        <header style="margin-bottom: 40px;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px;">
                <div>
                    <span style="display: inline-block; padding: 6px 16px; background: #dbeafe; color: #3b82f6; border-radius: 20px; font-size: 0.875rem; font-weight: 500;">
                        {{ $project->category_name ?? 'Проект' }}
                    </span>
                    @if($project->featured)
                    <span style="display: inline-block; margin-left: 10px; padding: 6px 12px; background: #fef3c7; color: #d97706; border-radius: 20px; font-size: 0.75rem; font-weight: 500;">
                        <i class="fas fa-star" style="margin-right: 4px;"></i>
                        Избранный проект
                    </span>
                    @endif
                </div>
                
                <div style="display: flex; gap: 10px;">
                    @if($project->project_url)
                    <a href="{{ $project->project_url }}" target="_blank" 
                       style="padding: 8px 16px; background: #3b82f6; color: white; border-radius: 6px; text-decoration: none; font-weight: 500; display: flex; align-items: center;">
                        <i class="fas fa-external-link-alt" style="margin-right: 6px;"></i>
                        Посетить сайт
                    </a>
                    @endif
                    @if($project->github_url)
                    <a href="{{ $project->github_url }}" target="_blank" 
                       style="padding: 8px 16px; background: #1f2937; color: white; border-radius: 6px; text-decoration: none; font-weight: 500; display: flex; align-items: center;">
                        <i class="fab fa-github" style="margin-right: 6px;"></i>
                        GitHub
                    </a>
                    @endif
                </div>
            </div>
            
            <h1 style="font-size: 2.5rem; font-weight: bold; margin-bottom: 20px; color: #1f2937; line-height: 1.2;">
                {{ $project->title }}
            </h1>
            
            <p style="color: #6b7280; font-size: 1.125rem; line-height: 1.6;">
                {{ $project->description }}
            </p>
        </header>

        <!-- Project Image -->
        <div style="margin-bottom: 40px;">
            <div style="height: 500px; overflow: hidden; border-radius: 12px; background: linear-gradient(135deg, #dbeafe 0%, #e0e7ff 100%); display: flex; align-items: center; justify-content: center; color: #3b82f6;">
                <i class="fas fa-briefcase" style="font-size: 120px;"></i>
            </div>
        </div>

        <!-- Project Details -->
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 40px; margin-bottom: 60px;">
            <!-- Main Content -->
            <div>
                <h2 style="font-size: 1.75rem; font-weight: bold; margin-bottom: 25px; color: #1f2937; padding-bottom: 15px; border-bottom: 2px solid #f3f4f6;">
                    О проекте
                </h2>
                
                <div style="line-height: 1.8; color: #374151;">
                    <p>{{ $project->description }}</p>
                    
                    <h3 style="font-size: 1.25rem; font-weight: bold; margin: 30px 0 15px; color: #1f2937;">Задачи и цели</h3>
                    <p>Основной целью проекта было создание современного и функционального решения, которое сочетает в себе красивый дизайн и удобство использования.</p>
                    
                    <h3 style="font-size: 1.25rem; font-weight: bold; margin: 30px 0 15px; color: #1f2937;">Реализация</h3>
                    <p>Проект был реализован с использованием современных технологий и лучших практик веб-разработки. Особое внимание уделялось производительности, доступности и адаптивности.</p>
                </div>
            </div>

            <!-- Sidebar -->
            <div>
                <!-- Technologies -->
                @if($project->technologies)
                <div style="background: white; border-radius: 12px; padding: 25px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); margin-bottom: 30px;">
                    <h3 style="font-size: 1.25rem; font-weight: bold; margin-bottom: 20px; color: #1f2937;">
                        <i class="fas fa-code" style="margin-right: 10px; color: #10b981;"></i>
                        Технологии
                    </h3>
                    <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                        @php
                            $techs = explode(',', $project->technologies);
                        @endphp
                        @foreach($techs as $tech)
                        <span style="padding: 8px 16px; background: #f3f4f6; color: #6b7280; border-radius: 8px; font-weight: 500;">
                            {{ trim($tech) }}
                        </span>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Project Info -->
                <div style="background: white; border-radius: 12px; padding: 25px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    <h3 style="font-size: 1.25rem; font-weight: bold; margin-bottom: 20px; color: #1f2937;">
                        <i class="fas fa-info-circle" style="margin-right: 10px; color: #8b5cf6;"></i>
                        Информация
                    </h3>
                    <ul style="list-style: none; padding: 0; margin: 0;">
                        <li style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #f3f4f6;">
                            <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 5px;">Категория</div>
                            <div style="font-weight: 500; color: #1f2937;">{{ $project->category_name ?? 'Проект' }}</div>
                        </li>
                        <li style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #f3f4f6;">
                            <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 5px;">Дата создания</div>
                            <div style="font-weight: 500; color: #1f2937;">{{ \Carbon\Carbon::parse($project->created_at)->format('d.m.Y') }}</div>
                        </li>
                        @if($project->project_url)
                        <li style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #f3f4f6;">
                            <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 5px;">Сайт проекта</div>
                            <div style="font-weight: 500;">
                                <a href="{{ $project->project_url }}" target="_blank" style="color: #3b82f6; text-decoration: none;">
                                    {{ parse_url($project->project_url, PHP_URL_HOST) }}
                                </a>
                            </div>
                        </li>
                        @endif
                        @if($project->github_url)
                        <li>
                            <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 5px;">Исходный код</div>
                            <div style="font-weight: 500;">
                                <a href="{{ $project->github_url }}" target="_blank" style="color: #3b82f6; text-decoration: none;">
                                    GitHub
                                </a>
                            </div>
                        </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>

        <!-- Related Projects -->
        @if(count($relatedProjects) > 0)
        <section style="margin-bottom: 60px;">
            <h2 style="font-size: 1.75rem; font-weight: bold; margin-bottom: 30px; color: #1f2937; padding-bottom: 15px; border-bottom: 2px solid #f3f4f6;">
                Похожие проекты
            </h2>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 25px;">
                @foreach($relatedProjects as $relatedProject)
                <div style="background: white; border-radius: 8px; padding: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    <h3 style="font-size: 1.125rem; font-weight: 600; margin-bottom: 10px; line-height: 1.4;">
                        <a href="{{ route('portfolio.show', $relatedProject->slug) }}" style="color: inherit; text-decoration: none;">
                            {{ Str::limit($relatedProject->title, 50) }}
                        </a>
                    </h3>
                    <div style="color: #6b7280; font-size: 0.875rem; margin-bottom: 15px;">
                        {{ \Carbon\Carbon::parse($relatedProject->created_at)->format('d.m.Y') }}
                    </div>
                    <a href="{{ route('portfolio.show', $relatedProject->slug) }}" 
                       style="color: #3b82f6; font-size: 0.875rem; font-weight: 500; text-decoration: none;">
                        Смотреть проект
                        <i class="fas fa-arrow-right" style="margin-left: 5px;"></i>
                    </a>
                </div>
                @endforeach
            </div>
        </section>
        @endif

        <!-- Back to Portfolio -->
        <div style="text-align: center;">
            <a href="{{ route('portfolio.index') }}" 
               style="display: inline-flex; align-items: center; padding: 12px 24px; background: white; color: #3b82f6; border: 2px solid #3b82f6; border-radius: 8px; font-weight: 600; text-decoration: none; transition: all 0.2s;">
                <i class="fas fa-arrow-left" style="margin-right: 10px;"></i>
                Вернуться к портфолио
            </a>
        </div>
    </div>
</div>
@endsection