@extends('layouts.admin')

@section('page-title', 'Управление категориями')
@section('breadcrumb')
    <li class="breadcrumb-item active">Категории</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Список категорий</h3>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                    
                    @if(count($categories) > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th style="width: 50px">ID</th>
                                    <th>Название</th>
                                    <th>Тип</th>
                                    <th>Статьи</th>
                                    <th>Проекты</th>
                                    <th style="width: 120px">Действия</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($categories as $category)
                                <tr>
                                    <td>{{ $category->id }}</td>
                                    <td>
                                        <strong>{{ $category->name }}</strong><br>
                                        <small class="text-muted">slug: {{ $category->slug }}</small>
                                    </td>
                                    <td>
                                        @if($category->type == 'post')
                                            <span class="badge bg-info">Статьи</span>
                                        @elseif($category->type == 'project')
                                            <span class="badge bg-success">Проекты</span>
                                        @else
                                            <span class="badge bg-primary">Оба</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $category->posts_count ?? 0 }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $category->projects_count ?? 0 }}</span>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-info" data-toggle="modal" data-target="#editCategoryModal{{ $category->id }}">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#deleteCategoryModal{{ $category->id }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>

                                <!-- Edit Modal -->
                                <div class="modal fade" id="editCategoryModal{{ $category->id }}" tabindex="-1" role="dialog">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Редактировать категорию</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-body">
                                                    <div class="form-group">
                                                        <label for="editName{{ $category->id }}">Название</label>
                                                        <input type="text" class="form-control" id="editName{{ $category->id }}" name="name" value="{{ $category->name }}" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="editType{{ $category->id }}">Тип</label>
                                                        <select class="form-control" id="editType{{ $category->id }}" name="type" required>
                                                            <option value="post" {{ $category->type == 'post' ? 'selected' : '' }}>Статьи</option>
                                                            <option value="project" {{ $category->type == 'project' ? 'selected' : '' }}>Проекты</option>
                                                            <option value="both" {{ $category->type == 'both' ? 'selected' : '' }}>Оба</option>
                                                        </select>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="editDescription{{ $category->id }}">Описание</label>
                                                        <textarea class="form-control" id="editDescription{{ $category->id }}" name="description" rows="3">{{ $category->description }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Отмена</button>
                                                    <button type="submit" class="btn btn-primary">Сохранить</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <!-- Delete Modal -->
                                <div class="modal fade" id="deleteCategoryModal{{ $category->id }}" tabindex="-1" role="dialog">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Удаление категории</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <div class="modal-body">
                                                    <p>Вы уверены, что хотите удалить категорию <strong>"{{ $category->name }}"</strong>?</p>
                                                    @if(($category->posts_count ?? 0) > 0 || ($category->projects_count ?? 0) > 0)
                                                    <div class="alert alert-warning">
                                                        <i class="fas fa-exclamation-triangle"></i>
                                                        В этой категории есть материалы:
                                                        <ul>
                                                            @if(($category->posts_count ?? 0) > 0)
                                                            <li>Статей: {{ $category->posts_count }}</li>
                                                            @endif
                                                            @if(($category->projects_count ?? 0) > 0)
                                                            <li>Проектов: {{ $category->projects_count }}</li>
                                                            @endif
                                                        </ul>
                                                    </div>
                                                    @endif
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Отмена</button>
                                                    <button type="submit" class="btn btn-danger">Удалить</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-4">
                        <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                        <h4>Нет категорий</h4>
                        <p class="text-muted">Создайте первую категорию с помощью формы справа.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Добавить категорию</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.categories.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="name">Название категории *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                            @error('name')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="type">Тип категории *</label>
                            <select class="form-control @error('type') is-invalid @enderror" id="type" name="type" required>
                                <option value="">Выберите тип</option>
                                <option value="post" {{ old('type') == 'post' ? 'selected' : '' }}>Только для статей</option>
                                <option value="project" {{ old('type') == 'project' ? 'selected' : '' }}>Только для проектов</option>
                                <option value="both" {{ old('type') == 'both' ? 'selected' : '' }}>Для статей и проектов</option>
                            </select>
                            @error('type')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="description">Описание (необязательно)</label>
                            <textarea class="form-control" id="description" name="description" rows="3">{{ old('description') }}</textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-plus mr-2"></i> Добавить категорию
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="card mt-3">
                <div class="card-header">
                    <h3 class="card-title">Справка по типам категорий</h3>
                </div>
                <div class="card-body">
                    <div class="alert alert-info mb-2">
                        <strong>Статьи</strong>
                        <p class="mb-0">Категория будет доступна только для статей блога</p>
                    </div>
                    <div class="alert alert-success mb-2">
                        <strong>Проекты</strong>
                        <p class="mb-0">Категория будет доступна только для проектов в портфолио</p>
                    </div>
                    <div class="alert alert-primary mb-0">
                        <strong>Оба</strong>
                        <p class="mb-0">Категория будет доступна и для статей, и для проектов</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Автоматическое заполнение slug при вводе названия
    const nameInput = document.getElementById('name');
    if (nameInput) {
        nameInput.addEventListener('input', function() {
            // Показываем пользователю, какой будет slug
            const slugPreview = document.getElementById('slugPreview');
            if (!slugPreview) {
                const slugDiv = document.createElement('div');
                slugDiv.id = 'slugPreview';
                slugDiv.className = 'form-text text-muted mt-1';
                slugDiv.innerHTML = 'Slug: <span id="slugValue"></span>';
                nameInput.parentNode.appendChild(slugDiv);
            }
            
            const slugValue = document.getElementById('slugValue');
            if (slugValue) {
                const slug = this.value
                    .toLowerCase()
                    .replace(/[^\w\u0400-\u04FF]+/g, '-')
                    .replace(/^-+|-+$/g, '');
                slugValue.textContent = slug;
            }
        });
    }
});
</script>
@endpush