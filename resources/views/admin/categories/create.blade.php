@extends('layouts.admin')

@section('page-title', 'Добавить категорию')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.categories.index') }}">Категории</a></li>
    <li class="breadcrumb-item active">Добавить категорию</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Добавить новую категорию</h3>
                </div>
                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label for="name">Название категории *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name') }}" 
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
                                <option value="post" {{ old('type') == 'post' ? 'selected' : '' }}>Для статей</option>
                                <option value="project" {{ old('type') == 'project' ? 'selected' : '' }}>Для проектов</option>
                                <option value="both" {{ old('type') == 'both' ? 'selected' : '' }}>Для статей и проектов</option>
                            </select>
                            @error('type')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                            <small class="form-text text-muted">
                                Выберите, для какого типа контента будет использоваться категория
                            </small>
                        </div>

                        <div class="form-group">
                            <label for="description">Описание</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="4" 
                                      placeholder="Введите описание категории">{{ old('description') }}</textarea>
                            @error('description')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i> Создать категорию
                        </button>
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-default">
                            <i class="fas fa-times mr-1"></i> Отмена
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Информация</h3>
                </div>
                <div class="card-body">
                    <h5><i class="fas fa-info-circle text-primary mr-2"></i>О категориях</h5>
                    <p class="text-muted">
                        Категории помогают организовать контент на сайте. Вы можете создавать категории для статей, проектов или для обоих типов контента.
                    </p>
                    
                    <div class="callout callout-info mt-3">
                        <h5><i class="fas fa-lightbulb mr-2"></i>Советы</h5>
                        <ul class="mb-0">
                            <li>Используйте понятные названия</li>
                            <li>Добавляйте описания для SEO</li>
                            <li>Выбирайте правильный тип категории</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .callout {
        border-left: 3px solid #17a2b8;
        padding: 10px 15px;
        background-color: #f8f9fa;
        margin: 0;
    }
</style>
@endpush