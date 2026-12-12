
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
                        и смотри историю участия в кабинете
                    </p>
                    <a href="{{ route('register') }}"
                       class="mt-8 inline-flex items-center rounded-xl bg-[#F4A261] px-6 py-3 text-[15px] font-semibold text-[#1A1A1A] transition hover:bg-[#e8914a]">
                        Стать волонтёром →
                    </a>
                </div>

                {{-- Категории в hero --}}
                <div class="flex flex-wrap gap-3 lg:max-w-sm lg:justify-end">
                    @foreach ($categories as $cat)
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

                @forelse ($events as $event)
                    @include('events.card')
                @empty
                    <p>Пока нет предстоящих мероприятий.</p>
                @endforelse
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

                @forelse ($newsItems as $item)
                    @include('news.card')
                @empty
                    <p>Новостей пока нет.</p>
                @endforelse
            </div>
        </section>

        {{-- ========== НАША АКТИВНОСТЬ ========== --}}
        <section class="mx-auto max-w-[1440px] px-6 pb-14 lg:px-10">
            <h2 class="mb-8 text-[26px] font-semibold text-[#1A1A1A]">Наша активность</h2>
            <div class="grid grid-cols-2 gap-4 rounded-2xl bg-white p-8 shadow-[0_4px_16px_rgba(0,0,0,0.08)] md:grid-cols-4">
                @foreach ($stats as $stat)
                    <div class="text-center">
                        <p class="text-[32px] font-bold text-[#2E7D4F]">{{ $stat['value'] }}</p>
                        <p class="mt-1 text-[14px] text-[#6B6B6B]">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        @if ($featuredEvent)
        <section class="mx-auto max-w-[1440px] px-6 pb-14 lg:px-10">
            <h2 class="mb-8 text-[26px] font-semibold text-[#1A1A1A]">Недавние мероприятия</h2>

            <div class="grid gap-6 lg:grid-cols-[1.6fr_1fr]">
                <div class="flex min-h-[320px] items-center justify-center overflow-hidden rounded-2xl bg-[#2E7D4F]">
                    <x-public-photo :photo="$featuredEvent->coverPhoto" :alt="$featuredEvent->coverPhoto?->caption ?: $featuredEvent->title" loading="lazy" class="h-full w-full object-cover">
                        <span class="text-[16px] text-white/80">Фото пока нет</span>
                    </x-public-photo>
                </div>

                <div class="rounded-2xl bg-white p-8 shadow-[0_4px_16px_rgba(0,0,0,0.08)]">
                    <h3 class="text-[18px] font-semibold text-[#1A1A1A]">{{ $featuredEvent->title }}</h3>
                    <p class="mt-4 text-[14px] leading-relaxed text-[#1A1A1A]">
                        {{ $featuredEvent->description }}
                    </p>
                    <span class="mt-6 inline-block rounded-full bg-[#E8F5E9] px-4 py-1.5 text-[13px] font-semibold text-[#2E7D4F]">
                    {{ $featuredEvent->category->title }}
                </span>
                    <p class="mt-4 text-[13px] text-[#6B6B6B]">{{ $featuredEvent->start_at->format('d.m.Y') }}</p>
                    <p class="text-[13px] text-[#6B6B6B]">{{ $featuredEvent->address }}</p>
                    <a href="{{ route('events.show', $featuredEvent) }}"
                       class="mt-6 inline-block text-[14px] font-semibold text-[#2E7D4F] hover:underline">
                        Подробнее →
                    </a>
                </div>
            </div>
        </section>

        @endif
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
                            'title' => 'История участия',
                            'desc' => 'Следите за записями и фактическими начислениями в кабинете',
                        ],
                        [
                            'title' => 'Опыт',
                            'desc' => 'Пробуйте новое, прокачивайте навыки и участвуйте в социальных проектах',
                        ],
                        [
                            'title' => 'Сообщество',
                            'desc' => 'Знакомьтесь с теми, кто разделяет ваши ценности',
                        ],
                        [
                            'title' => 'Новости',
                            'desc' => 'Читайте опубликованные материалы центра',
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
