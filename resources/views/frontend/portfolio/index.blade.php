@extends('layouts.app')

@section('title', 'Портфолио - ' . config('app.name'))
@section('description', 'Мои проекты и работы в веб-разработке и дизайне')

@section('content')
<div class="container" style="padding: 40px 0;">
    <div style="max-width: 1200px; margin: 0 auto;">
        <!-- Page Header -->
        <div style="text-align: center; margin-bottom: 50px;">
            <h1 style="font-size: 2.5rem; font-weight: bold; margin-bottom: 15px; color: #1f2937;">Портфолио</h1>
            <p style="color: #6b7280; max-width: 600px; margin: 0 auto;">
                Коллекция моих лучших проектов в веб-разработке, дизайне и не только
            </p>
        </div>

        <!-- Categories Filter -->
        @if(count($categories) > 0)
        <div style="margin-bottom: 40px;">
            <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 10px;">
                <button data-filter="all" class="portfolio-filter" style="padding: 8px 20px; background: #3b82f6; color: white; border: none; border-radius: 20px; cursor: pointer; font-weight: 500;">
                    Все проекты
                </button>
                @foreach($categories as $category)
                <button data-filter="category-{{ $category->id }}" class="portfolio-filter" style="padding: 8px 20px; background: white; color: #6b7280; border: 1px solid #d1d5db; border-radius: 20px; cursor: pointer; font-weight: 500;">
                    {{ $category->name }}
                </button>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Projects Grid -->
        @if(count($projects) > 0)
        <div class="portfolio-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 30px;">
            @foreach($projects as $project)
            <div class="portfolio-item" data-category="category-{{ $project->category_id }}" style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition: transform 0.3s;">
                <div style="height: 240px; overflow: hidden; background: linear-gradient(135deg, #dbeafe 0%, #e0e7ff 100%); display: flex; align-items: center; justify-content: center; color: #3b82f6;">
                    <i class="fas fa-briefcase" style="font-size: 80px;"></i>
                </div>
                <div style="padding: 25px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                        <span style="padding: 4px 12px; background: #dbeafe; color: #3b82f6; border-radius: 20px; font-size: 0.875rem; font-weight: 500;">
                            {{ $project->category_name ?? 'Проект' }}
                        </span>
                        @if($project->featured)
                        <span style="padding: 4px 12px; background: #fef3c7; color: #d97706; border-radius: 20px; font-size: 0.75rem; font-weight: 500;">
                            <i class="fas fa-star" style="margin-right: 4px;"></i>
                            Избранное
                        </span>
                        @endif
                    </div>
                    <h3 style="font-size: 1.25rem; font-weight: bold; margin-bottom: 12px; color: #1f2937;">{{ $project->title }}</h3>
                    <p style="color: #6b7280; margin-bottom: 20px; line-height: 1.5;">{{ Str::limit($project->description, 120) }}</p>
                    
                    @if($project->technologies)
                    <div style="margin-bottom: 20px;">
                        <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                            @php
                                $techs = explode(',', $project->technologies);
                            @endphp
                            @foreach(array_slice($techs, 0, 3) as $tech)
                            <span style="padding: 4px 10px; background: #f3f4f6; color: #6b7280; border-radius: 6px; font-size: 0.75rem;">
                                {{ trim($tech) }}
                            </span>
                            @endforeach
                            @if(count($techs) > 3)
                            <span style="padding: 4px 10px; background: #f3f4f6; color: #6b7280; border-radius: 6px; font-size: 0.75rem;">
                                +{{ count($techs) - 3 }}
                            </span>
                            @endif
                        </div>
                    </div>
                    @endif
                    
                    <div style="display: flex; gap: 15px;">
                        <a href="{{ route('portfolio.show', $project->slug) }}" 
                           style="flex: 1; padding: 10px; background: #3b82f6; color: white; text-align: center; border-radius: 6px; text-decoration: none; font-weight: 500;">
                            Подробнее
                        </a>
                        @if($project->project_url)
                        <a href="{{ $project->project_url }}" target="_blank" 
                           style="padding: 10px 15px; background: white; color: #3b82f6; border: 1px solid #3b82f6; border-radius: 6px; text-decoration: none; font-weight: 500;">
                            <i class="fas fa-external-link-alt"></i>
                        </a>
                        @endif
                        @if($project->github_url)
                        <a href="{{ $project->github_url }}" target="_blank" 
                           style="padding: 10px 15px; background: #1f2937; color: white; border-radius: 6px; text-decoration: none; font-weight: 500;">
                            <i class="fab fa-github"></i>
                        </a>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div style="text-align: center; padding: 60px 20px;">
            <i class="fas fa-briefcase" style="font-size: 64px; color: #d1d5db; margin-bottom: 20px;"></i>
            <h3 style="color: #6b7280; margin-bottom: 15px;">Пока нет проектов</h3>
            <p style="color: #9ca3af;">Скоро здесь появятся мои работы</p>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('.portfolio-filter');
    const portfolioItems = document.querySelectorAll('.portfolio-item');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from all buttons
            filterButtons.forEach(btn => {
                btn.style.background = 'white';
                btn.style.color = '#6b7280';
                btn.style.border = '1px solid #d1d5db';
            });
            
            // Add active class to clicked button
            this.style.background = '#3b82f6';
            this.style.color = 'white';
            this.style.border = '1px solid #3b82f6';
            
            const filterValue = this.getAttribute('data-filter');
            
            // Filter items
            portfolioItems.forEach(item => {
                if (filterValue === 'all' || item.getAttribute('data-category') === filterValue) {
                    item.style.display = 'block';
                    setTimeout(() => {
                        item.style.opacity = '1';
                        item.style.transform = 'translateY(0)';
                    }, 10);
                } else {
                    item.style.opacity = '0';
                    item.style.transform = 'translateY(20px)';
                    setTimeout(() => {
                        item.style.display = 'none';
                    }, 300);
                }
            });
        });
    });
});
</script>
@endpush