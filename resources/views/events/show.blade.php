
@extends('layouts.app')

@section('title', ($event['title'] ?? 'Мероприятие') . ' — Добро рядом')

@section('content')
    @php
        $event = $event ?? [
            'id' => 1,
            'title' => 'Помощь приюту для животных',
            'category' => 'Животные',
            'image' => null,
            'seats_left' => 7,
            'seats_total' => 25,
            'date' => '12 ноября 2026',
            'time' => '10:00 – 14:00',
            'address' => 'Москва, ул. Примерная, 12',
            'metro' => 'м. Сокольники',
            'hours' => 4,
            'description' => 'Помогаем приюту: уборка вольеров, выгул собак, кормление и общение с питомцами. Нужны волонтёры от 18 лет. Возьмите сменную одежду и хорошее настроение.',
            'coordinator' => [
                'name' => 'Мария Ковалёва',
                'role' => 'Ответственный координатор',
                'photo' => null,
            ],
            'organization' => [
                'name' => 'Приют «Друг»',
                'role' => 'Партнёр мероприятия',
            ],
            'is_registered' => false,
        ];
    @endphp

    <div class="min-h-screen bg-[#F7F6F3] text-[#1A1A1A]">

        {{-- Header --}}
        <header class="sticky top-0 z-50 w-full border-b border-[#E0E0E0] bg-white">
            <div class="mx-auto flex h-[72px] max-w-[1440px] items-center justify-between px-6 lg:px-10">
                <a href="{{ url('/') }}" class="text-[22px] font-bold text-[#2E7D4F]">Добро рядом</a>

                <nav class="hidden items-center gap-8 md:flex">
                    <a href="{{ route('events.index') }}" class="text-[15px] font-medium text-[#2E7D4F]">Мероприятия</a>
                    <a href="{{ route('news.index') }}" class="text-[15px] text-[#1A1A1A] hover:text-[#2E7D4F]">Новости</a>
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

        <main class="mx-auto max-w-[1440px] px-6 py-10 lg:px-10">
            <a href="{{ route('events.index') }}" class="text-[14px] font-semibold text-[#2E7D4F] hover:underline">
                ← Все мероприятия
            </a>

            <div class="mt-6 grid gap-8 lg:grid-cols-[1fr_400px]">
                {{-- Левая колонка: фото + детали --}}
                <div>
                    {{-- Фото --}}
                    <div class="flex h-[380px] items-center justify-center overflow-hidden rounded-2xl bg-[#2E7D4F]">
                        @if (!empty($event['image']))
                            <img src="{{ $event['image'] }}" alt="{{ $event['title'] }}" class="h-full w-full object-cover">
                        @else
                            <span class="text-[16px] text-white/80">Фото мероприятия</span>
                        @endif
                    </div>

                    {{-- Название --}}
                    <h1 class="mt-8 text-[28px] font-bold leading-tight text-[#1A1A1A] md:text-[32px]">
                        {{ $event['title'] }}
                    </h1>
                    <p class="mt-2 text-[14px] text-[#6B6B6B]">
                        Категория: {{ $event['category'] }}
                    </p>

                    {{-- Когда / Адрес / Часы --}}
                    <div class="mt-6 grid gap-4 sm:grid-cols-3">
                        <div class="rounded-2xl bg-white p-5 shadow-[0_4px_16px_rgba(0,0,0,0.06)]">
                            <p class="text-[13px] text-[#6B6B6B]">Когда</p>
                            <p class="mt-2 text-[15px] font-medium text-[#1A1A1A]">{{ $event['date'] }}</p>
                            <p class="mt-1 text-[14px] text-[#1A1A1A]">{{ $event['time'] }}</p>
                        </div>
                        <div class="rounded-2xl bg-white p-5 shadow-[0_4px_16px_rgba(0,0,0,0.06)]">
                            <p class="text-[13px] text-[#6B6B6B]">Адрес</p>
                            <p class="mt-2 text-[15px] font-medium text-[#1A1A1A]">{{ $event['address'] }}</p>
                            @if (!empty($event['metro']))
                                <p class="mt-1 text-[13px] text-[#6B6B6B]">{{ $event['metro'] }}</p>
                            @endif
                        </div>
                        <div class="rounded-2xl bg-white p-5 shadow-[0_4px_16px_rgba(0,0,0,0.06)]">
                            <p class="text-[13px] text-[#6B6B6B]">Начисляется</p>
                            <p class="mt-2 text-[22px] font-bold text-[#2E7D4F]">{{ $event['hours'] }} часа</p>
                        </div>
                    </div>

                    {{-- Описание --}}
                    <section class="mt-8">
                        <h2 class="text-[18px] font-semibold text-[#1A1A1A]">Описание</h2>
                        <p class="mt-3 text-[15px] leading-relaxed text-[#1A1A1A]">
                            {{ $event['description'] }}
                        </p>
                    </section>

                    {{-- Организаторы --}}
                    <section class="mt-8">
                        <h2 class="text-[18px] font-semibold text-[#1A1A1A]">Организаторы</h2>
                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            {{-- Координатор --}}
                            <div class="flex items-center gap-4 rounded-2xl bg-white p-5 shadow-[0_4px_16px_rgba(0,0,0,0.06)]">
                                <div class="flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-full bg-[#2E7D4F] text-white">
                                    @if (!empty($event['coordinator']['photo']))
                                        <img src="{{ $event['coordinator']['photo'] }}" alt="" class="h-full w-full object-cover">
                                    @else
                                        <span class="text-lg font-semibold">
                                        {{ mb_substr($event['coordinator']['name'] ?? 'К', 0, 1) }}
                                    </span>
                                    @endif
                                </div>
                                <div>
                                    <p class="text-[15px] font-semibold text-[#1A1A1A]">
                                        {{ $event['coordinator']['name'] ?? 'Координатор' }}
                                    </p>
                                    <p class="text-[13px] text-[#6B6B6B]">
                                        {{ $event['coordinator']['role'] ?? 'Ответственный координатор' }}
                                    </p>
                                </div>
                            </div>

                            {{-- Организация --}}
                            <div class="rounded-2xl bg-white p-5 shadow-[0_4px_16px_rgba(0,0,0,0.06)]">
                                <p class="text-[13px] text-[#6B6B6B]">Организация</p>
                                <p class="mt-2 text-[16px] font-semibold text-[#1A1A1A]">
                                    {{ $event['organization']['name'] ?? 'Организация' }}
                                </p>
                                <p class="mt-1 text-[13px] text-[#6B6B6B]">
                                    {{ $event['organization']['role'] ?? 'Партнёр мероприятия' }}
                                </p>
                            </div>
                        </div>
                    </section>
                </div>

                {{-- Правая колонка: карточка записи --}}
                <aside class="lg:sticky lg:top-24 lg:self-start">
                    <div class="rounded-2xl bg-white p-8 shadow-[0_4px_24px_rgba(0,0,0,0.08)]">
                        <h2 class="text-[18px] font-semibold text-[#1A1A1A]">Запись на мероприятие</h2>

                        <p class="mt-6 text-[13px] text-[#6B6B6B]">Осталось мест</p>
                        <p class="mt-1 text-[36px] font-bold leading-none text-[#2E7D4F]" id="seats-counter">
                            {{ $event['seats_left'] }} / {{ $event['seats_total'] }}
                        </p>
                        <p class="mt-3 text-[12px] text-[#9E9E9E]">
                            Счётчик обновляется сразу после записи
                        </p>

                        @if (!empty($event['is_registered']))
                            <button
                                type="button"
                                disabled
                                class="mt-8 w-full cursor-not-allowed rounded-xl bg-[#E0E0E0] py-3.5 text-[15px] font-semibold text-[#6B6B6B]"
                            >
                                Вы уже записаны
                            </button>
                        @elseif ($event['seats_left'] <= 0)
                            <button
                                type="button"
                                disabled
                                class="mt-8 w-full cursor-not-allowed rounded-xl bg-[#E0E0E0] py-3.5 text-[15px] font-semibold text-[#6B6B6B]"
                            >
                                Мест нет
                            </button>
                        @else
                            @auth
                                <form method="POST" action="{{ route('events.register', $event['id']) }}" class="mt-8">
                                    @csrf
                                    <button
                                        type="submit"
                                        class="w-full rounded-xl bg-[#2E7D4F] py-3.5 text-[15px] font-semibold text-white transition hover:bg-[#1B5E3A]"
                                    >
                                        Записаться
                                    </button>
                                </form>
                            @else
                                <a
                                    href="{{ route('login') }}"
                                    class="mt-8 block w-full rounded-xl bg-[#2E7D4F] py-3.5 text-center text-[15px] font-semibold text-white transition hover:bg-[#1B5E3A]"
                                >
                                    Войти, чтобы записаться
                                </a>
                            @endauth
                        @endif

                        <p class="mt-6 text-[13px] leading-relaxed text-[#6B6B6B]">
                            После записи координатор подтвердит участие.
                            На месте отметите присутствие по QR-коду мероприятия.
                        </p>
                    </div>
                </aside>
            </div>
        </main>

        {{-- Footer --}}
        <footer class="mt-16 w-full bg-[#1A1A1A] text-white">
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
                    © {{ date('Y') }} Добро рядом
                </div>
            </div>
        </footer>
    </div>
@endsection
