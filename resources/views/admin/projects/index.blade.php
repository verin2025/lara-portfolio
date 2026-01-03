@extends('layouts.admin')

@section('page-title', 'Проекты')
@section('breadcrumb')
    <li class="breadcrumb-item active">Проекты</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Список проектов</h3>
            <div class="card-tools">
                <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus mr-2"></i> Добавить проект
                </a>
            </div>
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
            
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th style="width: 50px;">ID</th>
                            <th>Название</th>
                            <th>Категория</th>
                            <th>Избранный</th>
                            <th>Дата</th>
                            <th style="width: 120px;">Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($projects as $project)
                        <tr>
                            <td>{{ $project->id }}</td>
                            <td>{{ Str::limit($project->title, 50) }}</td>
                            <td>{{ $project->category_name ?? 'Без категории' }}</td>
                            <td>
                                @if($project->featured)
                                    <span class="badge bg-success">Да</span>
                                @else
                                    <span class="badge bg-secondary">Нет</span>
                                @endif
                            </td>
                            <td>{{ \Carbon\Carbon::parse($project->created_at)->format('d.m.Y') }}</td>
                            <td>
                                <a href="{{ route('admin.projects.edit', $project->id) }}" class="btn btn-sm btn-info" title="Редактировать">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.projects.destroy', $project->id) }}" method="POST" style="display: inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Удалить" onclick="return confirm('Вы уверены?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="fas fa-briefcase fa-2x text-muted mb-3"></i>
                                <h4>Нет проектов</h4>
                                <p class="text-muted">Создайте первый проект</p>
                                <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus mr-2"></i> Добавить проект
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($projects->hasPages())
        <div class="card-footer">
            {{ $projects->links() }}
        </div>
        @endif
    </div>
</div>
@endsection