<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Доступ в «Добро рядом»

Веб-регистрация создаёт пользователя с ролью `volunteer` и его профиль. Кабинет по `/cabinet` позволяет менять своё имя, а волонтёру — также телефон и город. Назначать роли через эти формы нельзя.

Для восстановления пароля задайте публичный HTTPS-адрес приложения в `APP_URL` и настройте почтовый транспорт. При `MAIL_MAILER=log` сообщение со ссылкой записывается в журнал, а не отправляется адресату; доступ к журналам должен быть ограничен. Для развёртывания также нужен собственный `APP_KEY` и HTTPS с `SESSION_SECURE_COOKIE=true`.

Панель Filament 5 доступна по `/admin` через обычный вход. Администратор управляет мероприятиями, категориями, записями, новостями и ролями; координатор — только назначенными мероприятиями, их записями и своими новостями. Архив скрывает мероприятие из каталога, не удаляя историю. На главной панели — сумма часов по дате начисления за текущий месяц и топ-10 волонтёров за всё время; оба показателя включают поправки и ограничены доступными мероприятиями. После установки PHP-зависимостей опубликуйте ресурсы панели командой `php artisan filament:assets`.

Каталог показывает публичные мероприятия, а новости — материалы с наступившей датой публикации. Волонтёр с профилем может занять свободное место до начала открытого мероприятия и отменить свою запись до начала и фиксации участия. Повторная запись использует прежнюю строку; подтверждение заявки сотрудником не занимает второе место.

Каталог мероприятий использует Livewire 4: категория (`category`), дата (`date`, `YYYY-MM-DD`), название (`q`), сортировка (`sort`, `direction`) и страница (`page`) сохраняются в URL. Фильтр даты включает мероприятия, которые идут в любой момент выбранного дня; окончание точно в полночь не включает следующий день. При смене фильтра выдача начинается с первой страницы. В карточке запись и отмена обновляют число мест и кнопки без перезагрузки. Если место занял другой волонтёр, виден актуальный результат. Без Livewire JS работают обычные ссылки и HTML-формы.

`App\Actions\EventParticipation` — единая точка записи, изменения лимита и статуса, отметок посещаемости и начислений, в том числе из панели. На SQLite записывающие транзакции берут блокировку `BEGIN IMMEDIATE` до чтения занятости, с ожиданием до 5 секунд. Триггеры БД дополнительно защищают вместимость при вставке, реактивации или сокращении лимита. После завершения события администратор или назначенный координатор может один раз начислить фактические минуты за отмеченное присутствие; план не подставляется. Каждая дальнейшая поправка требует причины и сохраняется отдельной записью с автором.

### Благодарственное письмо

Из кабинета волонтёра можно открыть собственное благодарственное письмо по `/cabinet/letter`. Администратор открывает письмо выбранного волонтёра из раздела «Пользователи». Страница каждый раз рассчитывает подтверждённое время с поправками, показывает часы и остаток минут и печатается на A4 через браузер. Сервер не сохраняет копию письма.

### Медиа

В `/admin/events` можно добавить, заменить или удалить фотографию с описанием. Первая загруженная фотография служит обложкой; галерея доступна в карточке мероприятия и в связанной опубликованной новости. В `/admin/news` можно управлять обложкой, инфографикой итогов года и MP4. Сами файлы находятся на приватном локальном диске `media` (`storage/app/media`), а в SQLite — только относительные ключи. Для медиа **не нужен `storage:link`**; не открывайте этот каталог через веб-сервер. Публичные маршруты проверяют публикацию и видимость связанного мероприятия при каждом запросе.

Форматы изображений: JPEG, PNG и WebP, до 5 МиБ. Для MP4 с видеодорожкой (до 12 МиБ) процессу PHP нужен `ffprobe` в `PATH`; без него загрузка видео отклоняется. Для использования полного лимита настройте `upload_max_filesize` не ниже `12M`, `post_max_size` выше `12M` и соответствующий лимит веб-сервера. SQLite и приватный каталог следует резервировать совместно. Старые файлы публичного диска не переносятся и не удаляются автоматически.

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
