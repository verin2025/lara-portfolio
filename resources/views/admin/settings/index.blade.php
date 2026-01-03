@extends('layouts.admin')

@section('page-title', 'Настройки')
@section('breadcrumb')
    <li class="breadcrumb-item active">Настройки</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-3">
            <!-- Settings Menu -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Настройки</h3>
                </div>
                <div class="card-body p-0">
                    <ul class="nav nav-pills flex-column">
                        <li class="nav-item">
                            <a href="#general" class="nav-link active" data-toggle="tab">
                                <i class="fas fa-cog mr-2"></i> Основные
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#seo" class="nav-link" data-toggle="tab">
                                <i class="fas fa-search mr-2"></i> SEO
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#email" class="nav-link" data-toggle="tab">
                                <i class="fas fa-envelope mr-2"></i> Почта
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#social" class="nav-link" data-toggle="tab">
                                <i class="fas fa-share-alt mr-2"></i> Социальные сети
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#backup" class="nav-link" data-toggle="tab">
                                <i class="fas fa-database mr-2"></i> Резервные копии
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#system" class="nav-link" data-toggle="tab">
                                <i class="fas fa-server mr-2"></i> Система
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- System Info -->
            <div class="card mt-3">
                <div class="card-header">
                    <h3 class="card-title">Информация о системе</h3>
                </div>
                <div class="card-body">
                    <dl class="mb-0">
                        <dt>Laravel</dt>
                        <dd>{{ app()->version() }}</dd>
                        
                        <dt>PHP</dt>
                        <dd>{{ phpversion() }}</dd>
                        
                        <dt>База данных</dt>
                        <dd>MySQL</dd>
                        
                        <dt>Сервер</dt>
                        <dd>{{ $_SERVER['SERVER_SOFTWARE'] ?? 'Неизвестно' }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <!-- Settings Content -->
            <div class="tab-content">
                <!-- General Settings -->
                <div class="tab-pane active" id="general">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Основные настройки</h3>
                        </div>
                        <form action="#" method="POST">
                            @csrf
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="site_name">Название сайта</label>
                                    <input type="text" class="form-control" id="site_name" name="site_name" 
                                           value="{{ config('app.name', 'LaraPortfolio') }}" placeholder="Введите название сайта">
                                </div>

                                <div class="form-group">
                                    <label for="site_description">Описание сайта</label>
                                    <textarea class="form-control" id="site_description" name="site_description" 
                                              rows="3" placeholder="Введите описание сайта">Современное портфолио и блог разработчика</textarea>
                                </div>

                                <div class="form-group">
                                    <label for="site_email">Email администратора</label>
                                    <input type="email" class="form-control" id="site_email" name="site_email" 
                                           value="admin@laraportfolio.test" placeholder="Введите email">
                                </div>

                                <div class="form-group">
                                    <label for="timezone">Часовой пояс</label>
                                    <select class="form-control" id="timezone" name="timezone">
                                        <option value="Europe/Moscow" selected>Москва (Europe/Moscow)</option>
                                        <option value="UTC">UTC</option>
                                        <!-- Другие часовые пояса -->
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="language">Язык интерфейса</label>
                                    <select class="form-control" id="language" name="language">
                                        <option value="ru" selected>Русский</option>
                                        <option value="en">English</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="date_format">Формат даты</label>
                                    <select class="form-control" id="date_format" name="date_format">
                                        <option value="d.m.Y" selected>дд.мм.гггг</option>
                                        <option value="Y-m-d">гггг-мм-дд</option>
                                        <option value="m/d/Y">мм/дд/гггг</option>
                                    </select>
                                </div>

                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="maintenance_mode" name="maintenance_mode">
                                    <label class="form-check-label" for="maintenance_mode">Режим техобслуживания</label>
                                    <small class="form-text text-muted d-block">
                                        При включении этой опции сайт будет недоступен для посетителей
                                    </small>
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save mr-1"></i> Сохранить настройки
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- SEO Settings -->
                <div class="tab-pane" id="seo">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">SEO настройки</h3>
                        </div>
                        <form action="#" method="POST">
                            @csrf
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="meta_title">Мета-заголовок (Title)</label>
                                    <input type="text" class="form-control" id="meta_title" name="meta_title" 
                                           value="{{ config('app.name', 'LaraPortfolio') }}" placeholder="Введите мета-заголовок">
                                    <small class="form-text text-muted">
                                        Отображается в заголовке вкладки браузера
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label for="meta_description">Мета-описание (Description)</label>
                                    <textarea class="form-control" id="meta_description" name="meta_description" 
                                              rows="3" placeholder="Введите мета-описание">Современное портфолио и блог разработчика</textarea>
                                    <small class="form-text text-muted">
                                        Краткое описание сайта для поисковых систем
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label for="meta_keywords">Ключевые слова</label>
                                    <input type="text" class="form-control" id="meta_keywords" name="meta_keywords" 
                                           placeholder="веб-разработка, портфолио, блог, программирование">
                                    <small class="form-text text-muted">
                                        Укажите ключевые слова через запятую
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label for="robots_txt">Содержимое robots.txt</label>
                                    <textarea class="form-control" id="robots_txt" name="robots_txt" rows="6">
User-agent: *
Allow: /
Disallow: /admin/
Disallow: /login
Disallow: /register

Sitemap: {{ url('/sitemap.xml') }}</textarea>
                                </div>

                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="enable_sitemap" name="enable_sitemap" checked>
                                    <label class="form-check-label" for="enable_sitemap">Включить карту сайта (sitemap.xml)</label>
                                </div>

                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="enable_robots" name="enable_robots" checked>
                                    <label class="form-check-label" for="enable_robots">Включить robots.txt</label>
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save mr-1"></i> Сохранить SEO настройки
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Email Settings -->
                <div class="tab-pane" id="email">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Настройки почты</h3>
                        </div>
                        <form action="#" method="POST">
                            @csrf
                            <div class="card-body">
                                <h5>Настройки SMTP</h5>
                                <div class="form-group">
                                    <label for="mail_host">SMTP Хост</label>
                                    <input type="text" class="form-control" id="mail_host" name="mail_host" 
                                           value="smtp.mailtrap.io" placeholder="smtp.gmail.com">
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="mail_port">SMTP Порт</label>
                                            <input type="number" class="form-control" id="mail_port" name="mail_port" 
                                                   value="2525" placeholder="587">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="mail_encryption">Шифрование</label>
                                            <select class="form-control" id="mail_encryption" name="mail_encryption">
                                                <option value="tls" selected>TLS</option>
                                                <option value="ssl">SSL</option>
                                                <option value="">Без шифрования</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="mail_username">Имя пользователя</label>
                                    <input type="text" class="form-control" id="mail_username" name="mail_username" 
                                           placeholder="Введите имя пользователя SMTP">
                                </div>

                                <div class="form-group">
                                    <label for="mail_password">Пароль</label>
                                    <input type="password" class="form-control" id="mail_password" name="mail_password" 
                                           placeholder="Введите пароль SMTP">
                                </div>

                                <div class="form-group">
                                    <label for="mail_from_address">Email отправителя</label>
                                    <input type="email" class="form-control" id="mail_from_address" name="mail_from_address" 
                                           value="noreply@laraportfolio.test" placeholder="noreply@example.com">
                                </div>

                                <div class="form-group">
                                    <label for="mail_from_name">Имя отправителя</label>
                                    <input type="text" class="form-control" id="mail_from_name" name="mail_from_name" 
                                           value="{{ config('app.name', 'LaraPortfolio') }}" placeholder="Имя отправителя">
                                </div>

                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="test_email" name="test_email">
                                    <label class="form-check-label" for="test_email">Отправить тестовое письмо после сохранения</label>
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save mr-1"></i> Сохранить настройки почты
                                </button>
                                <button type="button" class="btn btn-info" onclick="testEmail()">
                                    <i class="fas fa-paper-plane mr-1"></i> Тест отправки
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Social Media Settings -->
                <div class="tab-pane" id="social">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Социальные сети</h3>
                        </div>
                        <form action="#" method="POST">
                            @csrf
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="social_facebook">
                                        <i class="fab fa-facebook text-primary mr-2"></i>Facebook
                                    </label>
                                    <input type="url" class="form-control" id="social_facebook" name="social_facebook" 
                                           placeholder="https://facebook.com/username">
                                </div>

                                <div class="form-group">
                                    <label for="social_instagram">
                                        <i class="fab fa-instagram text-danger mr-2"></i>Instagram
                                    </label>
                                    <input type="url" class="form-control" id="social_instagram" name="social_instagram" 
                                           placeholder="https://instagram.com/username">
                                </div>

                                <div class="form-group">
                                    <label for="social_twitter">
                                        <i class="fab fa-twitter text-info mr-2"></i>Twitter
                                    </label>
                                    <input type="url" class="form-control" id="social_twitter" name="social_twitter" 
                                           placeholder="https://twitter.com/username">
                                </div>

                                <div class="form-group">
                                    <label for="social_linkedin">
                                        <i class="fab fa-linkedin text-primary mr-2"></i>LinkedIn
                                    </label>
                                    <input type="url" class="form-control" id="social_linkedin" name="social_linkedin" 
                                           placeholder="https://linkedin.com/in/username">
                                </div>

                                <div class="form-group">
                                    <label for="social_github">
                                        <i class="fab fa-github mr-2"></i>GitHub
                                    </label>
                                    <input type="url" class="form-control" id="social_github" name="social_github" 
                                           placeholder="https://github.com/username">
                                </div>

                                <div class="form-group">
                                    <label for="social_telegram">
                                        <i class="fab fa-telegram text-info mr-2"></i>Telegram
                                    </label>
                                    <input type="url" class="form-control" id="social_telegram" name="social_telegram" 
                                           placeholder="https://t.me/username">
                                </div>

                                <div class="form-group">
                                    <label for="social_youtube">
                                        <i class="fab fa-youtube text-danger mr-2"></i>YouTube
                                    </label>
                                    <input type="url" class="form-control" id="social_youtube" name="social_youtube" 
                                           placeholder="https://youtube.com/c/username">
                                </div>

                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="show_social_links" name="show_social_links" checked>
                                    <label class="form-check-label" for="show_social_links">Показывать ссылки на социальные сети в футере</label>
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save mr-1"></i> Сохранить настройки
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Backup Settings -->
                <div class="tab-pane" id="backup">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Резервные копии</h3>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info">
                                <h5><i class="fas fa-info-circle mr-2"></i>Информация о резервных копиях</h5>
                                <p>Здесь вы можете настроить автоматическое создание резервных копий базы данных и файлов.</p>
                            </div>

                            <form action="#" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label for="backup_frequency">Частота резервного копирования</label>
                                    <select class="form-control" id="backup_frequency" name="backup_frequency">
                                        <option value="daily">Ежедневно</option>
                                        <option value="weekly" selected>Еженедельно</option>
                                        <option value="monthly">Ежемесячно</option>
                                        <option value="never">Никогда</option>
                                    </select>
                                </div>

                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="backup_database" name="backup_database" checked>
                                    <label class="form-check-label" for="backup_database">Включать базу данных в резервные копии</label>
                                </div>

                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="backup_files" name="backup_files">
                                    <label class="form-check-label" for="backup_files">Включать файлы (uploads, storage)</label>
                                </div>

                                <div class="form-group mt-3">
                                    <label for="backup_keep">Хранить копий</label>
                                    <input type="number" class="form-control" id="backup_keep" name="backup_keep" 
                                           value="7" min="1" max="365">
                                    <small class="form-text text-muted">
                                        Количество резервных копий для хранения (старые копии будут удаляться автоматически)
                                    </small>
                                </div>
                            </form>

                            <div class="mt-4">
                                <h5>Ручное создание резервной копии</h5>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-success" onclick="createBackup()">
                                        <i class="fas fa-database mr-1"></i> Создать резервную копию БД
                                    </button>
                                    <button class="btn btn-primary" onclick="createFullBackup()">
                                        <i class="fas fa-archive mr-1"></i> Полная резервная копия
                                    </button>
                                </div>
                            </div>

                            <div class="mt-4">
                                <h5>Существующие резервные копии</h5>
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle mr-2"></i>
                                    Нет доступных резервных копий
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- System Settings -->
                <div class="tab-pane" id="system">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Системные настройки</h3>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-warning">
                                <h5><i class="fas fa-exclamation-triangle mr-2"></i>Внимание!</h5>
                                <p>Изменение этих настроек может повлиять на работу сайта. Будьте осторожны.</p>
                            </div>

                            <form action="#" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label for="cache_driver">Драйвер кэша</label>
                                    <select class="form-control" id="cache_driver" name="cache_driver">
                                        <option value="file" selected>Файлы</option>
                                        <option value="database">База данных</option>
                                        <option value="redis">Redis</option>
                                        <option value="memcached">Memcached</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="session_driver">Драйвер сессий</label>
                                    <select class="form-control" id="session_driver" name="session_driver">
                                        <option value="file" selected>Файлы</option>
                                        <option value="database">База данных</option>
                                        <option value="cookie">Cookie</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="queue_driver">Драйвер очередей</label>
                                    <select class="form-control" id="queue_driver" name="queue_driver">
                                        <option value="sync" selected>Синхронный</option>
                                        <option value="database">База данных</option>
                                        <option value="redis">Redis</option>
                                    </select>
                                </div>

                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="enable_debug" name="enable_debug">
                                    <label class="form-check-label" for="enable_debug">Включить режим отладки (Debug Mode)</label>
                                    <small class="form-text text-muted d-block">
                                        Не включайте на продакшн сервере!
                                    </small>
                                </div>

                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="force_https" name="force_https">
                                    <label class="form-check-label" for="force_https">Принудительное использование HTTPS</label>
                                </div>

                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="enable_logging"
									                                    <label class="form-check-label" for="enable_logging">Включить логирование</label>
                                    <small class="form-text text-muted d-block">
                                        Записывать логи ошибок и действий в системе
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label for="log_level">Уровень логирования</label>
                                    <select class="form-control" id="log_level" name="log_level">
                                        <option value="error" selected>Только ошибки</option>
                                        <option value="warning">Предупреждения и ошибки</option>
                                        <option value="info">Информация, предупреждения и ошибки</option>
                                        <option value="debug">Все события (режим отладки)</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="file_size_limit">Лимит размера файла (MB)</label>
                                    <input type="number" class="form-control" id="file_size_limit" name="file_size_limit" 
                                           value="10" min="1" max="100">
                                    <small class="form-text text-muted">
                                        Максимальный размер файлов для загрузки
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label for="image_quality">Качество изображений (%)</label>
                                    <input type="number" class="form-control" id="image_quality" name="image_quality" 
                                           value="85" min="10" max="100">
                                    <small class="form-text text-muted">
                                        Качество сжатия загружаемых изображений
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label for="session_lifetime">Время жизни сессии (минуты)</label>
                                    <input type="number" class="form-control" id="session_lifetime" name="session_lifetime" 
                                           value="120" min="1" max="10080">
                                    <small class="form-text text-muted">
                                        Через сколько минут неактивности пользователь будет разлогинен
                                    </small>
                                </div>
                            </form>

                            <div class="mt-4">
                                <h5>Системные действия</h5>
                                <div class="d-flex flex-wrap gap-2">
                                    <button class="btn btn-info" onclick="clearCache()">
                                        <i class="fas fa-broom mr-1"></i> Очистить кэш
                                    </button>
                                    <button class="btn btn-warning" onclick="clearLogs()">
                                        <i class="fas fa-trash-alt mr-1"></i> Очистить логи
                                    </button>
                                    <button class="btn btn-danger" onclick="optimizeDatabase()">
                                        <i class="fas fa-tools mr-1"></i> Оптимизировать БД
                                    </button>
                                    <button class="btn btn-secondary" onclick="systemHealth()">
                                        <i class="fas fa-heartbeat mr-1"></i> Проверить здоровье системы
                                    </button>
                                </div>
                            </div>

                            <div class="mt-4">
                                <h5>Информация о здоровье системы</h5>
                                <div class="alert alert-success">
                                    <i class="fas fa-check-circle mr-2"></i>
                                    Все системы работают нормально. Последняя проверка: только что
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save mr-1"></i> Сохранить системные настройки
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Активация вкладок при загрузке
    document.addEventListener('DOMContentLoaded', function() {
        // Показываем активную вкладку из URL hash, если есть
        const hash = window.location.hash;
        if (hash) {
            const tabLink = document.querySelector(`a[href="${hash}"]`);
            if (tabLink) {
                tabLink.click();
            }
        }
    });

    // Функция для тестирования отправки email
    function testEmail() {
        if (confirm('Отправить тестовое письмо на адрес администратора?')) {
            // Здесь будет AJAX запрос для отправки тестового письма
            alert('Тестовое письмо отправлено! Проверьте почту администратора.');
        }
    }

    // Функция для создания резервной копии БД
    function createBackup() {
        if (confirm('Создать резервную копию базы данных?')) {
            // Здесь будет AJAX запрос для создания резервной копии
            showNotification('Создание резервной копии БД запущено...', 'info');
        }
    }

    // Функция для создания полной резервной копии
    function createFullBackup() {
        if (confirm('Создать полную резервную копию (БД + файлы)?')) {
            // Здесь будет AJAX запрос для создания полной резервной копии
            showNotification('Создание полной резервной копии запущено...', 'info');
        }
    }

    // Функции для системных действий
    function clearCache() {
        if (confirm('Очистить весь кэш системы?')) {
            showNotification('Очистка кэша...', 'info');
            // AJAX запрос для очистки кэша
        }
    }

    function clearLogs() {
        if (confirm('Очистить все логи системы?')) {
            showNotification('Очистка логов...', 'info');
            // AJAX запрос для очистки логов
        }
    }

    function optimizeDatabase() {
        if (confirm('Оптимизировать таблицы базы данных?')) {
            showNotification('Оптимизация БД...', 'info');
            // AJAX запрос для оптимизации БД
        }
    }

    function systemHealth() {
        showNotification('Проверка здоровья системы...', 'info');
        // AJAX запрос для проверки системы
    }

    // Вспомогательная функция для показа уведомлений
    function showNotification(message, type = 'info') {
        // Здесь можно интегрировать с библиотекой уведомлений
        alert(message);
    }
</script>

<style>
    .nav-pills .nav-link.active {
        background-color: #007bff;
        color: white;
    }
    
    .nav-pills .nav-link {
        border-radius: 0;
        padding: 0.75rem 1rem;
        color: #495057;
    }
    
    .nav-pills .nav-link:hover {
        background-color: #f8f9fa;
    }
    
    .tab-content {
        padding-top: 0;
    }
    
    .card {
        border: 1px solid #dee2e6;
        border-radius: 0.25rem;
        margin-bottom: 1rem;
    }
    
    .card-header {
        background-color: #f8f9fa;
        border-bottom: 1px solid #dee2e6;
        padding: 0.75rem 1rem;
    }
    
    .card-title {
        margin-bottom: 0;
        font-size: 1.1rem;
        font-weight: 600;
    }
    
    .form-check-input {
        margin-top: 0.3rem;
    }
    
    .btn {
        border-radius: 0.25rem;
        padding: 0.375rem 0.75rem;
    }
    
    .gap-2 {
        gap: 0.5rem;
    }
    
    dt {
        font-weight: 600;
        color: #6c757d;
        font-size: 0.875rem;
    }
    
    dd {
        margin-bottom: 0.5rem;
        color: #343a40;
    }
</style>
@endsection