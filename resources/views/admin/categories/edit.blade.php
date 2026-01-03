@extends('layouts.admin')

@section('page-title', 'Редактировать категорию: ' . $category->name)
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.categories.index') }}">Категории</a></li>
    <li class="breadcrumb-item active">Редактировать категорию</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Редактировать категорию</h3>
                </div>
                <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="form-group">
                            <label for="name">Название категории *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name', $category->name) }}" 
                                   placeholder="Введите название категории" required>
                            @error('name')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="type">Тип категории *</label>
                            <select class="form-control @error('type') is-invalid @enderror" 
                                    id="type" name="type" required>
                                <option value="">Выберите тип</option>
                                <option value="post" {{ old('type', $category->type) == 'post' ? 'selected' : '' }}>Для статей</option>
                                <option value="project" {{ old('type', $category->type) == 'project' ? 'selected' : '' }}>Для проектов</option>
                                <option value="both" {{ old('type', $category->type) == 'both' ? 'selected' : '' }}>Для статей и проектов</option>
                            </select>
                            @error('type')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="description">Описание</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="4" 
                                      placeholder="Введите описание категории">{{ old('description', $category->description) }}</textarea>
                            @error('description')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Информация о категории</label>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="info-box bg-light">
                                        <span class="info-box-icon bg-info"><i class="fas fa-newspaper"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Статей</span>
                                            <span class="info-box-number">{{ $category->posts_count ?? 0 }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-box bg-light">
                                        <span class="info-box-icon bg-success"><i class="fas fa-briefcase"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Проектов</span>
                                            <span class="info-box-number">{{ $category->projects_count ?? 0 }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i> Сохранить изменения
                        </button>
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-default">
                            <i class="fas fa-times mr-1"></i> Отмена
                        </a>
                        @if(($category->posts_count ?? 0) == 0 && ($category->projects_count ?? 0) == 0)
                        <button type="button" class="btn btn-danger float-right" 
                                onclick="if(confirm('Вы уверены что хотите удалить эту категорию?')) { document.getElementById('delete-form').submit(); }">
                            <i class="fas fa-trash mr-1"></i> Удалить
                        </button>
                        @endif
                    </div>
                </form>

                @if(($category->posts_count ?? 0) == 0 && ($category->projects_count ?? 0) == 0)
                <form id="delete-form" action="{{ route('admin.categories.destroy', $category->id) }}" 
                      method="POST" style="display: none;">
                    @csrf
                    @method('DELETE')
                </form>
                @endif
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Информация о категории</h3>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="category-icon" style="font-size: 48px; color: #6c757d;">
                            @if($category->type == 'post')
                            <i class="fas fa-newspaper"></i>
                            @elseif($category->type == 'project')
                            <i class="fas fa-briefcase"></i>
                            @else
                            <i class="fas fa-tags"></i>
                            @endif
                        </div>
                        <h4>{{ $category->name }}</h4>
                        <span class="badge 
                            @if($category->type == 'post') badge-info
                            @elseif($category->type == 'project') badge-success
                            @else badge-primary @endif">
                            {{ $category->type == 'post' ? 'Статьи' : ($category->type == 'project' ? 'Проекты' : 'Все') }}
                        </span>
                    </div>

                    <dl class="row">
                        <dt class="col-sm-5">Slug:</dt>
                        <dd class="col-sm-7"><code>{{ $category->slug }}</code></dd>

                        <dt class="col-sm-5">Создана:</dt>
                        <dd class="col-sm-7">{{ $category->created_at->format('d.m.Y H:i') }}</dd>

                        <dt class="col-sm-5">Обновлена:</dt>
                        <dd class="col-sm-7">{{ $category->updated_at->format('d.m.Y H:i') }}</dd>
                    </dl>

                    @if($category->description)
                    <div class="callout callout-info">
                        <h5>Описание:</h5>
                        <p>{{ $category->description }}</p>
                    </div>
                    @endif

                    @if(($category->posts_count ?? 0) > 0 || ($category->projects_count ?? 0) > 0)
                    <div class="alert alert-warning">
                        <h5><i class="fas fa-exclamation-triangle mr-2"></i>Внимание!</h5>
                        <p>Эта категория содержит контент. Вы можете изменить её название и описание, но не можете удалить её пока есть связанные записи.</p>
                    </div>
                    @endif
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h3 class="card-title">Быстрые действия</h3>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-list mr-1"></i> Все категории
                        </a>
                        <a href="{{ route('admin.categories.create') }}" class="btn btn-outline-success">
                            <i class="fas fa-plus mr-1"></i> Новая категория
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .category-icon {
        transition: transform 0.3s;
    }
    .category-icon:hover {
        transform: scale(1.1);
    }
    .info-box {
        border-radius: 8px;
        padding: 10px;
    }
    .info-box-icon {
        border-radius: 8px;
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>
@endpush