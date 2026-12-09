
@extends('layouts.app')

@section('title', 'Добро рядом — волонтёрский центр')

@section('content')
    <div class="bg-[#F7F6F3] text-[#1A1A1A]">

        {{-- ========== HEADER ========== --}}
        <header class="sticky top-0 z-50 w-full bg-white border-b border-[#E0E0E0]">
            <div class="mx-auto flex h-[72px] max-w-[1440px] items-center justify-between px-6 lg:px-10">
                <a href="{{ url('/') }}" class="text-[22px] font-bold text-[#2E7D4F]">
                    Добро рядом
                </a>

                <nav class="hidden items-center gap-8 md:flex">
                    <a href="{{ route('events.index') }}" class="text-[15px] text-[#1A1A1A] hover:text-[#2E7D4F]">Мероприятия</a>
                    <a href="{{ route('news.index') }}" class="text-[15px] text-[#1A1A1A] hover:text-[#2E7D4F]">Новости</a>
                    <a href="{{ url('/#partners') }}" class="text-[15px] text-[#1A1A1A] hover:text-[#2E7D4F]">Партнёры</a>
                </nav>

                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ route('cabinet') }}"
                           class="rounded-[10px] border-2 border-[#2E7D4F] px-5 py-2 text-[14px] font-semibold text-[#2E7D4F] hover:bg-[#E8F5E9]">
                            Кабинет
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="rounded-[10px] border-2 border-[#2E7D4F] px-5 py-2 text-[14px] font-semibold text-[#2E7D4F] hover:bg-[#E8F5E9]">
                            Войти
                        </a>
                        <a href="{{ route('register') }}"
                           class="rounded-[10px] bg-[#2E7D4F] px-5 py-2 text-[13px] font-semibold text-white hover:bg-[#1B5E3A]">
                            Регистрация
                        </a>
                    @endauth
                </div>
            </div>
        </header>

        {{-- ========== HERO ========== --}}
        <section class="relative w-full overflow-hidden bg-[#2E7D4F]">
            <div class="mx-auto flex max-w-[1440px] flex-col gap-8 px-6 py-16 lg:flex-row lg:items-center lg:justify-between lg:px-10 lg:py-20">
                <div class="max-w-xl">
                    <h1 class="text-5xl font-bold leading-tight text-white md:text-6xl">
                        Добро<br>рядом
                    </h1>
                    <p class="mt-5 text-base leading-relaxed text-white/95 md:text-lg">
                        Записывайся на мероприятия, копи часы<br class="hidden sm:block">
                        и получай благодарственные письма
                    </p>
                    <a href="{{ route('register') }}"
                       class="mt-8 inline-flex items-center rounded-xl bg-[#F4A261] px-6 py-3 text-[15px] font-semibold text-[#1A1A1A] transition hover:bg-[#e8914a]">
                        Стать волонтёром →
                    </a>
                </div>

                {{-- Категории в hero --}}
                <div class="flex flex-wrap gap-3 lg:max-w-sm lg:justify-end">
                    @foreach (['Экология', 'Животные', 'Социальная', 'Культура'] as $cat)
                        <a href="{{ route('events.index', ['category' => $cat]) }}"
                           class="rounded-full bg-[#1B5E3A] px-5 py-2 text-[13px] text-white transition hover:bg-[#164d30]">
                            {{ $cat }}
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ========== БЛИЖАЙШИЕ МЕРОПРИЯТИЯ ========== --}}
        <section class="mx-auto max-w-[1440px] px-6 py-14 lg:px-10">
            <div class="mb-8 flex items-end justify-between">
                <h2 class="text-[26px] font-semibold text-[#1A1A1A]">Ближайшие мероприятия</h2>
                <a href="{{ route('events.index') }}" class="text-[14px] font-semibold text-[#2E7D4F] hover:underline">
                    Все мероприятия →
                </a>
            </div>

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @php
                    $events = $upcomingEvents ?? [
                        ['title' => 'Помощь приюту «Друг»', 'date' => '12 ноя', 'seats' => 7, 'partner' => 'Приют «Друг»', 'image' => null],
                        ['title' => 'Уборка парка Сокольники', 'date' => '15 ноя', 'seats' => 12, 'partner' => 'Парк Сокольники', 'image' => null],
                        ['title' => 'Детский праздник в центре', 'date' => '20 ноя', 'seats' => 3, 'partner' => 'Детский дом №3', 'image' => null],
                    ];
                @endphp

                @foreach ($events as $event)
                    <article class="overflow-hidden rounded-2xl bg-white shadow-[0_4px_16px_rgba(0,0,0,0.08)]">
                        <div class="relative h-[150px] bg-[#2E7D4F]">
                            @if (!empty($event['image']))
                                <img src="{{ $event['image'] }}" alt="{{ $event['title'] }}" class="h-full w-full object-cover">
                            @endif
                            <span class="absolute left-4 top-4 rounded-lg bg-[#F4A261] px-3 py-1 text-[12px] font-semibold text-white">
                            {{ $event['date'] }}
                        </span>
                        </div>
                        <div class="p-5">
                            <h3 class="text-[16px] font-semibold text-[#1A1A1A]">{{ $event['title'] }}</h3>
                            <p class="mt-2 text-[13px] font-semibold text-[#2E7D4F]">
                                Осталось {{ $event['seats'] }} {{ $event['seats'] === 1 ? 'место' : ($event['seats'] < 5 ? 'места' : 'мест') }}
                            </p>
                            @if (!empty($event['partner']))
                                <p class="mt-1 text-[13px] text-[#6B6B6B]">{{ $event['partner'] }}</p>
                            @endif
                            <a href="{{ $event['url'] ?? route('events.show', $event['id'] ?? 1) }}"
                               class="mt-5 inline-flex rounded-[10px] bg-[#2E7D4F] px-5 py-2 text-[13px] font-semibold text-white hover:bg-[#1B5E3A]">
                                Записаться
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- ========== НОВОСТИ ЦЕНТРА ========== --}}
        <section class="mx-auto max-w-[1440px] px-6 pb-14 lg:px-10">
            <div class="mb-8 flex items-end justify-between">
                <h2 class="text-[26px] font-semibold text-[#1A1A1A]">Новости центра</h2>
                <a href="{{ route('news.index') }}" class="text-[14px] font-semibold text-[#2E7D4F] hover:underline">
                    Все новости →
                </a>
            </div>

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @php
                    $newsItems = $latestNews ?? [
                        ['title' => 'Итоги ноября: 860 часов добра', 'date' => '5 ноября 2026', 'image' => null],
                        ['title' => 'Открыт набор на декабрьские акции', 'date' => '10 ноября 2026', 'image' => null],
                        ['title' => 'Фотоотчёт: уборка парка', 'date' => '28 октября 2026', 'image' => null],
                    ];
                @endphp

                @foreach ($newsItems as $item)
                    <article class="overflow-hidden rounded-2xl bg-white shadow-[0_4px_16px_rgba(0,0,0,0.08)]">
                        <div class="h-[140px] bg-[#1B5E3A]">
                            @if (!empty($item['image']))
                                <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" class="h-full w-full object-cover">
                            @endif
                        </div>
                        <div class="p-5">
                            <p class="text-[12px] text-[#6B6B6B]">{{ $item['date'] }}</p>
                            <h3 class="mt-2 text-[16px] font-semibold text-[#1A1A1A]">{{ $item['title'] }}</h3>
                            <a href="{{ $item['url'] ?? route('news.show', $item['id'] ?? 1) }}"
                               class="mt-4 inline-block text-[13px] font-semibold text-[#2E7D4F] hover:underline">
                                Читать →
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- ========== НАША АКТИВНОСТЬ ========== --}}
        <section class="mx-auto max-w-[1440px] px-6 pb-14 lg:px-10">
            <h2 class="mb-8 text-[26px] font-semibold text-[#1A1A1A]">Наша активность</h2>
            <div class="grid grid-cols-2 gap-4 rounded-2xl bg-white p-8 shadow-[0_4px_16px_rgba(0,0,0,0.08)] md:grid-cols-4">
                @php
                    $stats = $stats ?? [
                        ['value' => '1 240', 'label' => 'волонтёров'],
                        ['value' => '8 560', 'label' => 'часов'],
                        ['value' => '312', 'label' => 'мероприятий'],
                        ['value' => '48', 'label' => 'городов'],
                    ];
                @endphp
                @foreach ($stats as $stat)
                    <div class="text-center">
                        <p class="text-[32px] font-bold text-[#2E7D4F]">{{ $stat['value'] }}</p>
                        <p class="mt-1 text-[14px] text-[#6B6B6B]">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- ========== МЫ СОТРУДНИЧАЕМ ========== --}}
        <section id="partners" class="mx-auto max-w-[1440px] px-6 pb-14 lg:px-10">
            <h2 class="mb-8 text-[26px] font-semibold text-[#1A1A1A]">Мы сотрудничаем</h2>

            <div class="grid gap-8 lg:grid-cols-[1fr_340px]">
                <div class="grid gap-6 sm:grid-cols-2 md:grid-cols-3">
                    @php
                        $partners = $partners ?? [
                            'Приют «Друг»', 'ЭкоЦентр', 'Детский дом №3',
                            'Фонд «Помощь»', 'Парк Сокольники', 'ВУЗ «Дружба»',
                        ];
                    @endphp
                    @foreach ($partners as $partner)
                        <div class="flex items-center gap-4">
                            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-[#2E7D4F] text-sm font-bold text-white">
                                {{ mb_substr($partner, 0, 1) }}
                            </div>
                            <div>
                                <p class="text-[15px] font-semibold text-[#1A1A1A]">{{ $partner }}</p>
                                <p class="text-[13px] text-[#6B6B6B]">Партнёр центра</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Подписка --}}
                <div class="rounded-2xl bg-white p-6 shadow-[0_4px_16px_rgba(0,0,0,0.08)]">
                    <h3 class="text-[18px] font-semibold text-[#1A1A1A]">Узнавайте о новостях первым</h3>
                    <p class="mt-3 text-[13px] leading-relaxed text-[#6B6B6B]">
                        Подпишитесь на рассылку и не пропускайте акции
                    </p>
                    <form action="{{ route('newsletter.subscribe') }}" method="POST" class="mt-5 space-y-3">
                        @csrf
                        <input type="email"
                               name="email"
                               required
                               placeholder="Ваша почта"
                               class="w-full rounded-[10px] border border-[#E0E0E0] bg-[#F7F6F3] px-4 py-3 text-[14px] text-[#1A1A1A] placeholder:text-[#9E9E9E] focus:border-[#2E7D4F] focus:outline-none focus:ring-1 focus:ring-[#2E7D4F]">
                        <button type="submit"
                                class="w-full rounded-[10px] bg-[#2E7D4F] py-3 text-[14px] font-semibold text-white hover:bg-[#1B5E3A]">
                            Подписаться
                        </button>
                    </form>
                </div>
            </div>
        </section>

        {{-- ========== НЕДАВНИЕ МЕРОПРИЯТИЯ ========== --}}
        <section class="mx-auto max-w-[1440px] px-6 pb-14 lg:px-10">
            <h2 class="mb-8 text-[26px] font-semibold text-[#1A1A1A]">Недавние мероприятия</h2>

            <div class="grid gap-6 lg:grid-cols-[1.6fr_1fr]">
                <div class="flex min-h-[320px] items-center justify-center overflow-hidden rounded-2xl bg-[#2E7D4F]">
                    @if (!empty($featuredEvent['image'] ?? null))
                        <img src="{{ $featuredEvent['image'] }}" alt="" class="h-full w-full object-cover">
                    @else
                        <span class="text-[16px] text-white/80">Фото с мероприятия</span>
                    @endif
                </div>

                <div class="rounded-2xl bg-white p-8 shadow-[0_4px_16px_rgba(0,0,0,0.08)]">
                    <h3 class="text-[18px] font-semibold text-[#1A1A1A]">О мероприятии</h3>
                    <p class="mt-4 text-[14px] leading-relaxed text-[#1A1A1A]">
                        {{ $featuredEvent['description'] ?? 'В ноябре волонтёры центра «Добро рядом» провели 18 мероприятий: экологические акции, помощь приютам и социальные выезды. Суммарно отработано 860 часов.' }}
                    </p>
                    <span class="mt-6 inline-block rounded-full bg-[#E8F5E9] px-4 py-1.5 text-[13px] font-semibold text-[#2E7D4F]">
                    {{ $featuredEvent['category'] ?? 'Экология' }}
                </span>
                    <p class="mt-4 text-[13px] text-[#6B6B6B]">{{ $featuredEvent['date'] ?? '28 октября 2026' }}</p>
                    <p class="text-[13px] text-[#6B6B6B]">{{ $featuredEvent['location'] ?? 'Москва · Парк Сокольники' }}</p>
                    <a href="{{ $featuredEvent['url'] ?? route('events.index') }}"
                       class="mt-6 inline-block text-[14px] font-semibold text-[#2E7D4F] hover:underline">
                        Подробнее →
                    </a>
                </div>
            </div>
        </section>

        {{-- ========== КАК НАЧАТЬ? ========== --}}
        <section class="mx-auto max-w-[1440px] px-6 pb-10 lg:px-10">
            <h2 class="mb-8 text-[26px] font-semibold text-[#1A1A1A]">Как начать?</h2>

            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                {{-- Шаг 1 --}}
                <div class="rounded-2xl bg-white p-6 shadow-[0_4px_16px_rgba(0,0,0,0.08)]">
                    <div class="flex items-start gap-3">
                        <span class="text-5xl font-bold leading-none text-[#2E7D4F]">1</span>
                        <div>
                            <h3 class="text-[18px] font-semibold text-[#1A1A1A]">Найдите дело</h3>
                            <p class="mt-2 text-[14px] leading-relaxed text-[#6B6B6B]">
                                Мероприятие, проект или что-то по душе
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Шаг 2 --}}
                <div class="rounded-2xl bg-white p-6 shadow-[0_4px_16px_rgba(0,0,0,0.08)]">
                    <div class="flex items-start gap-3">
                        <span class="text-5xl font-bold leading-none text-[#2E7D4F]">2</span>
                        <div>
                            <h3 class="text-[18px] font-semibold text-[#1A1A1A]">Запишитесь</h3>
                            <p class="mt-2 text-[14px] leading-relaxed text-[#6B6B6B]">
                                Организатор подтвердит ваше участие
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Шаг 3 --}}
                <div class="rounded-2xl bg-white p-6 shadow-[0_4px_16px_rgba(0,0,0,0.08)]">
                    <div class="flex items-start gap-3">
                        <span class="text-5xl font-bold leading-none text-[#2E7D4F]">3</span>
                        <div>
                            <h3 class="text-[18px] font-semibold text-[#1A1A1A]">Приходите</h3>
                            <p class="mt-2 text-[14px] leading-relaxed text-[#6B6B6B]">
                                Сделайте доброе дело
                            </p>
                        </div>
                    </div>
                </div>

                {{-- CTA --}}
                <div class="flex flex-col justify-between rounded-2xl bg-[#2E7D4F] p-6 shadow-[0_4px_16px_rgba(0,0,0,0.08)]">
                    <div>
                        <h3 class="text-[18px] font-semibold text-white">Готовы помочь?</h3>
                        <p class="mt-2 text-[13px] text-white/90">
                            Выберите мероприятие и запишитесь
                        </p>
                    </div>
                    <a href="{{ route('events.index') }}"
                       class="mt-6 inline-flex w-fit items-center rounded-[10px] bg-[#F4A261] px-5 py-2.5 text-[14px] font-semibold text-[#1A1A1A] hover:bg-[#e8914a]">
                        Записаться →
                    </a>
                </div>
            </div>
        </section>

        {{-- ========== ПРЕИМУЩЕСТВА ========== --}}
        <section class="mx-auto max-w-[1440px] px-6 pb-16 lg:px-10">
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @php
                    $benefits = [
                        [
                            'title' => 'Книжка волонтёра',
                            'desc' => 'Все добрые дела в одном документе. Копите часы и обменивайте их на баллы к ЕГЭ или стипендию',
                        ],
                        [
                            'title' => 'Опыт',
                            'desc' => 'Пробуйте новое, прокачивайте навыки и участвуйте в социальных проектах',
                        ],
                        [
                            'title' => 'Сообщество',
                            'desc' => 'Тысячи волонтёров рядом. Знакомьтесь с теми, кто разделяет ваши ценности',
                        ],
                        [
                            'title' => 'Обучение',
                            'desc' => 'Бесплатные курсы и мастер-классы для волонтёров от партнёров центра',
                        ],
                    ];
                @endphp
                @foreach ($benefits as $b)
                    <div class="rounded-2xl bg-white p-6 shadow-[0_4px_16px_rgba(0,0,0,0.08)]">
                        <h3 class="text-[18px] font-semibold text-[#1A1A1A]">{{ $b['title'] }}</h3>
                        <p class="mt-3 text-[14px] leading-relaxed text-[#6B6B6B]">{{ $b['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- ========== ПОДБОРКА ДЛЯ ВАС (если есть в макете) ========== --}}
        <section class="mx-auto max-w-[1440px] px-6 pb-16 lg:px-10">
            <div class="mb-8 flex items-end justify-between">
                <h2 class="text-[26px] font-semibold text-[#1A1A1A]">Подборка для вас</h2>
                <a href="{{ route('events.index') }}" class="text-[14px] font-semibold text-[#2E7D4F] hover:underline">
                    Все мероприятия →
                </a>
            </div>

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach (($events ?? []) as $event)
                    <article class="overflow-hidden rounded-2xl bg-white shadow-[0_4px_16px_rgba(0,0,0,0.08)]">
                        <div class="relative h-[150px] bg-[#2E7D4F]">
                        <span class="absolute left-4 top-4 rounded-lg bg-[#F4A261] px-3 py-1 text-[12px] font-semibold text-white">
                            {{ $event['date'] }}
                        </span>
                        </div>
                        <div class="p-5">
                            <h3 class="text-[16px] font-semibold text-[#1A1A1A]">{{ $event['title'] }}</h3>
                            <p class="mt-2 text-[13px] font-semibold text-[#2E7D4F]">
                                Осталось {{ $event['seats'] }} мест
                            </p>
                            <a href="{{ $event['url'] ?? route('events.show', $event['id'] ?? 1) }}"
                               class="mt-5 inline-flex rounded-[10px] bg-[#2E7D4F] px-5 py-2 text-[13px] font-semibold text-white hover:bg-[#1B5E3A]">
                                Записаться
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- ========== FOOTER ========== --}}
        <footer class="w-full bg-[#1A1A1A] text-white">
            <div class="mx-auto grid max-w-[1440px] gap-10 px-6 py-12 md:grid-cols-3 lg:px-10">
                <div>
                    <p class="text-[20px] font-bold">Добро рядом</p>
                    <p class="mt-2 text-[13px] text-[#9E9E9E]">Городской волонтёрский центр</p>
                </div>
                <div>
                    <p class="text-[14px] font-semibold">Навигация</p>
                    <ul class="mt-3 space-y-2 text-[13px] text-[#9E9E9E]">
                        <li><a href="{{ route('events.index') }}" class="hover:text-white">Мероприятия</a></li>
                        <li><a href="{{ route('news.index') }}" class="hover:text-white">Новости</a></li>
                    </ul>
                </div>
                <div>
                    <p class="text-[14px] font-semibold">Контакты</p>
                    <p class="mt-3 text-[13px]">+7 (495) 382-17-64</p>
                    <p class="mt-1 text-[13px]">info@dobro-ryadom.ru</p>
                </div>
            </div>
            <div class="border-t border-white/10">
                <div class="mx-auto max-w-[1440px] px-6 py-4 text-[12px] text-[#6B6B6B] lg:px-10">
                    © {{ date('Y') }} Добро рядом. Все права защищены.
                </div>
            </div>
        </footer>

    </div>
@endsection
