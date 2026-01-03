@extends('layouts.app')

@section('title', 'Контакты - ' . config('app.name'))
@section('description', 'Свяжитесь со мной для обсуждения вашего проекта или сотрудничества')

@section('content')
<div class="container" style="padding: 40px 0;">
    <div style="max-width: 1200px; margin: 0 auto;">
        <!-- Page Header -->
        <div style="text-align: center; margin-bottom: 50px;">
            <h1 style="font-size: 2.5rem; font-weight: bold; margin-bottom: 15px; color: #1f2937;">Контакты</h1>
            <p style="color: #6b7280; max-width: 600px; margin: 0 auto;">
                Свяжитесь со мной для обсуждения вашего проекта, сотрудничества или просто чтобы поздороваться
            </p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 40px; margin-bottom: 60px;">
            <!-- Contact Form -->
            <div style="background: white; border-radius: 12px; padding: 40px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                <h2 style="font-size: 1.75rem; font-weight: bold; margin-bottom: 30px; color: #1f2937;">Отправить сообщение</h2>
                
                @if(session('success'))
                <div style="padding: 15px; background: #d1fae5; color: #065f46; border-radius: 8px; margin-bottom: 25px; border: 1px solid #a7f3d0;">
                    {{ session('success') }}
                </div>
                @endif
                
                <form method="POST" action="{{ route('contact.store') }}">
                    @csrf
                    
                    <div style="margin-bottom: 20px;">
                        <label for="name" style="display: block; margin-bottom: 8px; color: #6b7280; font-weight: 500;">Имя *</label>
                        <input type="text" id="name" name="name" required 
                               style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 1rem;"
                               value="{{ old('name') }}">
                        @error('name')
                            <span style="color: #ef4444; font-size: 0.875rem; margin-top: 5px; display: block;">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div style="margin-bottom: 20px;">
                        <label for="email" style="display: block; margin-bottom: 8px; color: #6b7280; font-weight: 500;">Email *</label>
                        <input type="email" id="email" name="email" required 
                               style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 1rem;"
                               value="{{ old('email') }}">
                        @error('email')
                            <span style="color: #ef4444; font-size: 0.875rem; margin-top: 5px; display: block;">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div style="margin-bottom: 20px;">
                        <label for="subject" style="display: block; margin-bottom: 8px; color: #6b7280; font-weight: 500;">Тема *</label>
                        <input type="text" id="subject" name="subject" required 
                               style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 1rem;"
                               value="{{ old('subject') }}">
                        @error('subject')
                            <span style="color: #ef4444; font-size: 0.875rem; margin-top: 5px; display: block;">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div style="margin-bottom: 25px;">
                        <label for="message" style="display: block; margin-bottom: 8px; color: #6b7280; font-weight: 500;">Сообщение *</label>
                        <textarea id="message" name="message" required rows="6"
                                  style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 1rem; resize: vertical;">{{ old('message') }}</textarea>
                        @error('message')
                            <span style="color: #ef4444; font-size: 0.875rem; margin-top: 5px; display: block;">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <button type="submit" 
                            style="width: 100%; padding: 14px; background: #3b82f6; color: white; border: none; border-radius: 6px; font-size: 1rem; font-weight: 600; cursor: pointer; transition: background 0.2s;">
                        Отправить сообщение
                    </button>
                </form>
            </div>

            <!-- Contact Information -->
            <div>
                <div style="background: white; border-radius: 12px; padding: 40px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); margin-bottom: 30px;">
                    <h2 style="font-size: 1.75rem; font-weight: bold; margin-bottom: 30px; color: #1f2937;">Контактная информация</h2>
                    
                    <ul style="list-style: none; padding: 0; margin: 0;">
                        <li style="margin-bottom: 25px; padding-bottom: 25px; border-bottom: 1px solid #f3f4f6;">
                            <div style="display: flex; align-items: flex-start; gap: 15px;">
                                <div style="width: 48px; height: 48px; background: #dbeafe; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-envelope" style="color: #3b82f6; font-size: 1.25rem;"></i>
                                </div>
                                <div>
                                    <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 5px;">Email</div>
                                    <div style="font-weight: 500; color: #1f2937;">hello@laraportfolio.test</div>
                                </div>
                            </div>
                        </li>
                        
                        <li style="margin-bottom: 25px; padding-bottom: 25px; border-bottom: 1px solid #f3f4f6;">
                            <div style="display: flex; align-items: flex-start; gap: 15px;">
                                <div style="width: 48px; height: 48px; background: #f3e8ff; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-phone" style="color: #8b5cf6; font-size: 1.25rem;"></i>
                                </div>
                                <div>
                                    <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 5px;">Телефон</div>
                                    <div style="font-weight: 500; color: #1f2937;">+7 (999) 123-45-67</div>
                                </div>
                            </div>
                        </li>
                        
                        <li style="margin-bottom: 25px;">
                            <div style="display: flex; align-items: flex-start; gap: 15px;">
                                <div style="width: 48px; height: 48px; background: #fef3c7; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-map-marker-alt" style="color: #d97706; font-size: 1.25rem;"></i>
                                </div>
                                <div>
                                    <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 5px;">Адрес</div>
                                    <div style="font-weight: 500; color: #1f2937;">Москва, Россия</div>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>

                <!-- Social Links -->
                <div style="background: white; border-radius: 12px; padding: 40px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    <h2 style="font-size: 1.75rem; font-weight: bold; margin-bottom: 30px; color: #1f2937;">Социальные сети</h2>
                    
                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px;">
                        <a href="#" style="display: flex; align-items: center; gap: 12px; padding: 15px; background: #1f2937; color: white; border-radius: 8px; text-decoration: none; font-weight: 500;">
                            <i class="fab fa-github" style="font-size: 1.25rem;"></i>
                            GitHub
                        </a>
                        
                        <a href="#" style="display: flex; align-items: center; gap: 12px; padding: 15px; background: #3b82f6; color: white; border-radius: 8px; text-decoration: none; font-weight: 500;">
                            <i class="fab fa-linkedin-in" style="font-size: 1.25rem;"></i>
                            LinkedIn
                        </a>
                        
                        <a href="#" style="display: flex; align-items: center; gap: 12px; padding: 15px; background: #ec4899; color: white; border-radius: 8px; text-decoration: none; font-weight: 500;">
                            <i class="fab fa-instagram" style="font-size: 1.25rem;"></i>
                            Instagram
                        </a>
                        
                        <a href="#" style="display: flex; align-items: center; gap: 12px; padding: 15px; background: #0ea5e9; color: white; border-radius: 8px; text-decoration: none; font-weight: 500;">
                            <i class="fab fa-telegram" style="font-size: 1.25rem;"></i>
                            Telegram
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- FAQ Section -->
        <div style="background: white; border-radius: 12px; padding: 50px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h2 style="font-size: 2rem; font-weight: bold; margin-bottom: 40px; text-align: center; color: #1f2937;">
                Часто задаваемые вопросы
            </h2>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
                <div>
                    <h3 style="font-size: 1.25rem; font-weight: bold; margin-bottom: 15px; color: #1f2937;">
                        <i class="fas fa-question-circle" style="color: #3b82f6; margin-right: 10px;"></i>
                        Как быстро вы отвечаете?
                    </h3>
                    <p style="color: #6b7280; line-height: 1.6;">
                        Обычно я отвечаю в течение 24 часов в рабочие дни. В выходные время ответа может быть больше.
                    </p>
                </div>
                
                <div>
                    <h3 style="font-size: 1.25rem; font-weight: bold; margin-bottom: 15px; color: #1f2937;">
                        <i class="fas fa-question-circle" style="color: #3b82f6; margin-right: 10px;"></i>
                        Вы работаете удаленно?
                    </h3>
                    <p style="color: #6b7280; line-height: 1.6;">
                        Да, я работаю удаленно и могу сотрудничать с клиентами из любой точки мира.
                    </p>
                </div>
                
                <div>
                    <h3 style="font-size: 1.25rem; font-weight: bold; margin-bottom: 15px; color: #1f2937;">
                        <i class="fas fa-question-circle" style="color: #3b82f6; margin-right: 10px;"></i>
                        Как начать проект?
                    </h3>
                    <p style="color: #6b7280; line-height: 1.6;">
                        Заполните форму выше или напишите мне на почту. Мы обсудим детали и составим план работы.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection