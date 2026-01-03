@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
<div class="container" style="max-width: 400px; margin: 100px auto;">
    <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <h2 style="text-align: center; margin-bottom: 30px; color: #1f2937;">Регистрация</h2>
        
        <form method="POST" action="{{ route('register') }}">
            @csrf
            
            <div style="margin-bottom: 20px;">
                <label for="name" style="display: block; margin-bottom: 5px; color: #6b7280;">Имя</label>
                <input type="text" id="name" name="name" required 
                       style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 4px;"
                       value="{{ old('name') }}">
                @error('name')
                    <span style="color: #ef4444; font-size: 0.875rem;">{{ $message }}</span>
                @enderror
            </div>
            
            <div style="margin-bottom: 20px;">
                <label for="email" style="display: block; margin-bottom: 5px; color: #6b7280;">Email</label>
                <input type="email" id="email" name="email" required 
                       style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 4px;"
                       value="{{ old('email') }}">
                @error('email')
                    <span style="color: #ef4444; font-size: 0.875rem;">{{ $message }}</span>
                @enderror
            </div>
            
            <div style="margin-bottom: 20px;">
                <label for="password" style="display: block; margin-bottom: 5px; color: #6b7280;">Пароль</label>
                <input type="password" id="password" name="password" required 
                       style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 4px;">
                @error('password')
                    <span style="color: #ef4444; font-size: 0.875rem;">{{ $message }}</span>
                @enderror
            </div>
            
            <div style="margin-bottom: 20px;">
                <label for="password_confirmation" style="display: block; margin-bottom: 5px; color: #6b7280;">Подтверждение пароля</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required 
                       style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 4px;">
            </div>
            
            <button type="submit" 
                    style="width: 100%; padding: 12px; background: #10b981; color: white; border: none; border-radius: 4px; font-weight: 600; cursor: pointer;">
                Зарегистрироваться
            </button>
        </form>
        
        <div style="margin-top: 20px; text-align: center;">
            <a href="{{ route('login') }}" style="color: #6b7280; text-decoration: none;">
                Уже есть аккаунт? Войти
            </a>
        </div>
    </div>
</div>
@endsection
