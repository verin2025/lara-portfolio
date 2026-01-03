@extends('layouts.admin')

@section('page-title', 'Добавить проект')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.projects.index') }}">Проекты</a></li>
    <li class="breadcrumb-item active">Добавить</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Добавить новый проект</h3>
            <div class="card-tools">
                <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left mr-2"></i> Назад
                </a>
            </div>
        </div>
        <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label for="title">Название проекта *</label>
                            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" 
                                   value="{{ old('title') }}" required>
                            @error('title')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="description">Описание *</label>
                            <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" 
                                      rows="10" required>{{ old('description') }}</textarea>
                            @error('description')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="technologies">Технологии</label>
                            <textarea name="technologies" id="technologies" class="form-control @error('technologies') is-invalid @enderror" 
                                      rows="3" placeholder="Laravel, Vue.js, Tailwind CSS">{{ old('technologies') }}</textarea>
                            @error('technologies')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                            <small class="form-text text-muted">Перечислите технологии через запятую</small>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="category_id">Категория *</label>
                            <select name="category_id" id="category_id" class="form-control @error('category_id') is-invalid @enderror" required>
                                <option value="">Выберите категорию</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="image">Изображение *</label>
                            <div class="custom-file">
                                <input type="file" name="image" id="image" class="custom-file-input @error('image') is-invalid @enderror" 
                                       accept="image/*" required>
                                <label class="custom-file-label" for="image">Выберите файл</label>
                                @error('image')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <small class="form-text text-muted">Максимальный размер: 2MB</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="project_url">URL проекта</label>
                            <input type="url" name="project_url" id="project_url" class="form-control @error('project_url') is-invalid @enderror" 
                                   value="{{ old('project_url') }}" placeholder="https://example.com">
                            @error('project_url')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="github_url">GitHub URL</label>
                            <input type="url" name="github_url" id="github_url" class="form-control @error('github_url') is-invalid @enderror" 
                                   value="{{ old('github_url') }}" placeholder="https://github.com/username/project">
                            @error('github_url')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="order">Порядок отображения</label>
                            <input type="number" name="order" id="order" class="form-control @error('order') is-invalid @enderror" 
                                   value="{{ old('order', 0) }}" min="0">
                            @error('order')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" name="featured" id="featured" class="custom-control-input" value="1" 
                                       {{ old('featured') ? 'checked' : '' }}>
                                <label class="custom-control-label" for="featured">Избранный проект</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-2"></i> Сохранить проект
                </button>
                <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">
                    Отмена
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelector('.custom-file-input').addEventListener('change', function(e) {
        var fileName = document.getElementById("image").files[0].name;
        var nextSibling = e.target.nextElementSibling;
        nextSibling.innerText = fileName;
    });
</script>
@endpush