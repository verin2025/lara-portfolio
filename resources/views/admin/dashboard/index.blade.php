@extends('layouts.admin')

@section('page-title', 'Панель управления')
@section('breadcrumb')
    <li class="breadcrumb-item active">Панель управления</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Stats -->
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $stats['posts'] }}</h3>
                    <p>Статей</p>
                </div>
                <div class="icon">
                    <i class="fas fa-newspaper"></i>
                </div>
                <a href="{{ route('admin.posts.index') }}" class="small-box-footer">
                    Подробнее <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
        
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ $stats['projects'] }}</h3>
                    <p>Проектов</p>
                </div>
                <div class="icon">
                    <i class="fas fa-briefcase"></i>
                </div>
                <a href="{{ route('admin.projects.index') }}" class="small-box-footer">
                    Подробнее <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
        
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ $stats['published_posts'] }}</h3>
                    <p>Опубликованных статей</p>
                </div>
                <div class="icon">
                    <i class="fas fa-eye"></i>
                </div>
                <a href="{{ route('admin.posts.index') }}" class="small-box-footer">
                    Подробнее <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
        
        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>{{ $stats['messages'] }}</h3>
                    <p>Новых сообщений</p>
                </div>
                <div class="icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <a href="{{ route('admin.messages.index') }}" class="small-box-footer">
                    Подробнее <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Быстрые действия</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <a href="{{ route('admin.posts.create') }}" class="btn btn-primary btn-block mb-3">
                                <i class="fas fa-plus mr-2"></i> Новая статья
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('admin.projects.create') }}" class="btn btn-success btn-block mb-3">
                                <i class="fas fa-plus mr-2"></i> Новый проект
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('admin.categories.index') }}" class="btn btn-info btn-block mb-3">
                                <i class="fas fa-tags mr-2"></i> Категории
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('admin.messages.index') }}" class="btn btn-warning btn-block mb-3">
                                <i class="fas fa-envelope mr-2"></i> Сообщения
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- System Info -->
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Информация о системе</h3>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Laravel версия
                            <span class="badge bg-primary">{{ app()->version() }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            PHP версия
                            <span class="badge bg-success">{{ phpversion() }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Окружение
                            <span class="badge bg-info">{{ config('app.env') }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Статистика сайта</h3>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Всего статей
                            <span class="badge bg-primary">{{ $stats['posts'] }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Всего проектов
                            <span class="badge bg-success">{{ $stats['projects'] }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Всего сообщений
                            <span class="badge bg-warning">{{ DB::table('contact_messages')->count() }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection