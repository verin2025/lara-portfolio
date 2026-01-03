<nav style="position: sticky; top: 0; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); border-bottom: 1px solid #e5e7eb; z-index: 50;">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; padding: 15px 0;">
            <!-- Logo -->
            <a href="{{ url('/') }}" style="display: flex; align-items: center; gap: 10px; text-decoration: none;">
                <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                    <span style="color: white; font-weight: bold; font-size: 1.25rem;">LP</span>
                </div>
                <span style="font-size: 1.5rem; font-weight: bold; color: #1f2937;">{{ config('app.name') }}</span>
            </a>

            <!-- Desktop Navigation -->
            <div style="display: flex; align-items: center; gap: 30px;">
                <a href="{{ url('/') }}" 
                   style="color: {{ request()->is('/') ? '#3b82f6' : '#6b7280' }}; font-weight: 500; text-decoration: none; transition: color 0.2s;">
                    Главная
                </a>
                <a href="{{ url('/portfolio') }}" 
                   style="color: {{ request()->is('portfolio*') ? '#3b82f6' : '#6b7280' }}; font-weight: 500; text-decoration: none; transition: color 0.2s;">
                    Портфолио
                </a>
                <a href="{{ url('/blog') }}" 
                   style="color: {{ request()->is('blog*') ? '#3b82f6' : '#6b7280' }}; font-weight: 500; text-decoration: none; transition: color 0.2s;">
                    Блог
                </a>
                <a href="{{ url('/contact') }}" 
                   style="color: {{ request()->is('contact*') ? '#3b82f6' : '#6b7280' }}; font-weight: 500; text-decoration: none; transition: color 0.2s;">
                    Контакты
                </a>
                
                <!-- Auth Links -->
                @auth
                    <a href="{{ url('/admin/dashboard') }}" 
                       style="padding: 8px 16px; background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%); color: white; font-weight: 600; border-radius: 6px; text-decoration: none;">
                        Админ-панель
                    </a>
                    <form method="POST" action="{{ url('/logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" 
                                style="padding: 8px 16px; border: 1px solid #d1d5db; color: #6b7280; font-weight: 500; border-radius: 6px; background: white; cursor: pointer;">
                            Выйти
                        </button>
                    </form>
                @else
                    <a href="{{ url('/login') }}" 
                       style="color: #6b7280; font-weight: 500; text-decoration: none;">
                        Войти
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>