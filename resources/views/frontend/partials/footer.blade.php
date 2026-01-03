<footer style="background: #111827; color: white; padding-top: 48px; padding-bottom: 32px;">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; margin-bottom: 40px;">
            <!-- Logo and description -->
            <div>
                <a href="{{ route('home') }}" style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px; text-decoration: none;">
                    <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                        <span style="color: white; font-weight: bold; font-size: 1.25rem;">LP</span>
                    </div>
                    <span style="font-size: 1.5rem; font-weight: bold; color: white;">{{ config('app.name') }}</span>
                </a>
                <p style="color: #9ca3af; margin-bottom: 24px; line-height: 1.5;">
                    Создаю современные веб-приложения с фокусом на пользовательский опыт и производительность.
                </p>
                <div style="display: flex; gap: 15px;">
                    <a href="#" style="width: 40px; height: 40px; background: #1f2937; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; text-decoration: none;">
                        <i class="fab fa-github"></i>
                    </a>
                    <a href="#" style="width: 40px; height: 40px; background: #1f2937; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; text-decoration: none;">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    <a href="#" style="width: 40px; height: 40px; background: #1f2937; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; text-decoration: none;">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" style="width: 40px; height: 40px; background: #1f2937; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; text-decoration: none;">
                        <i class="fab fa-telegram"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 style="font-size: 1.125rem; font-weight: bold; margin-bottom: 20px;">Быстрые ссылки</h3>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <li style="margin-bottom: 10px;"><a href="{{ route('home') }}" style="color: #9ca3af; text-decoration: none;">Главная</a></li>
                    <li style="margin-bottom: 10px;"><a href="{{ route('portfolio.index') }}" style="color: #9ca3af; text-decoration: none;">Портфолио</a></li>
                    <li style="margin-bottom: 10px;"><a href="{{ route('blog.index') }}" style="color: #9ca3af; text-decoration: none;">Блог</a></li>
                    <li style="margin-bottom: 10px;"><a href="{{ route('contact.index') }}" style="color: #9ca3af; text-decoration: none;">Контакты</a></li>
                </ul>
            </div>

            <!-- Services -->
            <div>
                <h3 style="font-size: 1.125rem; font-weight: bold; margin-bottom: 20px;">Услуги</h3>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <li style="margin-bottom: 10px; color: #9ca3af;">Веб-разработка</li>
                    <li style="margin-bottom: 10px; color: #9ca3af;">UI/UX Дизайн</li>
                    <li style="margin-bottom: 10px; color: #9ca3af;">Консалтинг</li>
                    <li style="margin-bottom: 10px; color: #9ca3af;">Техническая поддержка</li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h3 style="font-size: 1.125rem; font-weight: bold; margin-bottom: 20px;">Контакты</h3>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <li style="margin-bottom: 15px; display: flex; align-items: flex-start; gap: 12px;">
                        <i class="fas fa-envelope" style="color: #60a5fa; margin-top: 3px;"></i>
                        <span style="color: #9ca3af;">hello@laraportfolio.test</span>
                    </li>
                    <li style="margin-bottom: 15px; display: flex; align-items: flex-start; gap: 12px;">
                        <i class="fas fa-phone" style="color: #60a5fa; margin-top: 3px;"></i>
                        <span style="color: #9ca3af;">+7 (999) 123-45-67</span>
                    </li>
                    <li style="display: flex; align-items: flex-start; gap: 12px;">
                        <i class="fas fa-map-marker-alt" style="color: #60a5fa; margin-top: 3px;"></i>
                        <span style="color: #9ca3af;">Москва, Россия</span>
                    </li>
                </ul>
            </div>
        </div>

        <div style="border-top: 1px solid #374151; padding-top: 30px; text-align: center;">
            <p style="color: #6b7280; margin: 0;">
                © {{ date('Y') }} {{ config('app.name') }}. Все права защищены.
            </p>
            <p style="color: #4b5563; font-size: 0.875rem; margin-top: 10px;">
                Сделано с <i class="fas fa-heart" style="color: #ef4444; margin: 0 5px;"></i> на Laravel
            </p>
        </div>
    </div>
</footer>
