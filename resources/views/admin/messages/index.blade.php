@extends('layouts.admin')

@section('page-title', 'Сообщения')
@section('breadcrumb')
    <li class="breadcrumb-item active">Сообщения</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Сообщения от посетителей</h3>
        </div>
        <div class="card-body">
            @if(count($messages) > 0)
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Имя</th>
                            <th>Email</th>
                            <th>Тема</th>
                            <th>Дата</th>
                            <th>Статус</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($messages as $message)
                        <tr>
                            <td>{{ $message->id }}</td>
                            <td>{{ $message->name }}</td>
                            <td>{{ $message->email }}</td>
                            <td>{{ Str::limit($message->subject, 30) }}</td>
                            <td>{{ \Carbon\Carbon::parse($message->created_at)->format('d.m.Y H:i') }}</td>
                            <td>
                                @if($message->read)
                                <span class="badge bg-success">Прочитано</span>
                                @else
                                <span class="badge bg-warning">Новое</span>
                                @endif
                            </td>
                            <td>
                                <a href="#" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <button class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-4">
                <i class="fas fa-envelope fa-3x text-muted mb-3"></i>
                <h4>Нет сообщений</h4>
                <p class="text-muted">Пока никто не оставил сообщений через форму обратной связи.</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection