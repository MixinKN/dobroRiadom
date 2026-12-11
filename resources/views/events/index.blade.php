
@extends('layouts.app')

@section('title', 'Мероприятия — Добро рядом')

@section('content')
    @php
        $categories = $categories ?? ['Все', 'Экология', 'Животные', 'Социальная'];
        $activeCategory = $activeCategory ?? 'Все';
        $events = $events ?? [
            ['id' => 1, 'title' => 'Помощь приюту «Друг»', 'date' => '12 ноя', 'seats' => 10, 'image' => null],
            ['id' => 2, 'title' => 'Уборка парка Сокольники', 'date' => '15 ноя', 'seats' => 9, 'image' => null],
            ['id' => 3, 'title' => 'Детский праздник в центре', 'date' => '20 ноя', 'seats' => 8, 'image' => null],
            ['id' => 4, 'title' => 'Сбор вещей для нуждающихся', 'date' => '22 ноя', 'seats' => 7, 'image' => null],
            ['id' => 5, 'title' => 'Экологический субботник', 'date' => '25 ноя', 'seats' => 6, 'image' => null],
            ['id' => 6, 'title' => 'Помощь пожилым', 'date' => '28 ноя', 'seats' => 5, 'image' => null],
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
                        <a href="{{ route('cabinet') }}" class="rounded-[10px] border-2 border-[#2E7D4F] px-5 py-2 text-[14px] font-semibold text-[#2E7D4F] hover:bg-[#E8F5E9]">Кабинет</a>
                    @else
                        <a href="{{ route('login') }}" class="rounded-[10px] border-2 border-[#2E7D4F] px-5 py-2 text-[14px] font-semibold text-[#2E7D4F] hover:bg-[#E8F5E9]">Войти</a>
                        <a href="{{ route('register') }}" class="rounded-[10px] bg-[#2E7D4F] px-5 py-2 text-[13px] font-semibold text-white hover:bg-[#1B5E3A]">Регистрация</a>
                    @endauth
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-[1440px] px-6 py-10 lg:px-10">
            <h1 class="text-[32px] font-bold text-[#1A1A1A]">Мероприятия</h1>

            {{-- Фильтры категорий --}}
            <div class="mt-6 flex flex-wrap gap-3">
                @foreach ($categories as $cat)
                    <a href="{{ route('events.index', ['category' => $cat === 'Все' ? null : $cat]) }}"
                       class="rounded-full px-5 py-2 text-[14px] transition
                   {{ $activeCategory === $cat
                        ? 'bg-[#2E7D4F] text-white'
                        : 'bg-white text-[#1A1A1A] shadow-sm hover:bg-[#E8F5E9]' }}">
                        {{ $cat }}
                    </a>
                @endforeach
            </div>

            <p class="mt-6 text-[14px] text-[#6B6B6B]">
                Найдено {{ count($events) }} {{ trans_choice('мероприятие|мероприятия|мероприятий', count($events)) }}
            </p>

            {{-- Сетка карточек --}}
            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($events as $event)
                    <article class="overflow-hidden rounded-2xl bg-white shadow-[0_4px_16px_rgba(0,0,0,0.08)]">
                        <div class="relative h-[140px] bg-[#2E7D4F]">
                            @if (!empty($event['image']))
                                <img src="{{ $event['image'] }}" alt="{{ $event['title'] }}" class="h-full w-full object-cover">
                            @endif
                            <span class="absolute left-4 top-4 rounded-lg bg-[#F4A261] px-3 py-1 text-[12px] font-semibold text-white">
                            {{ $event['date'] }}
                        </span>
                        </div>
                        <div class="p-5">
                            <h2 class="text-[16px] font-semibold text-[#1A1A1A]">{{ $event['title'] }}</h2>
                            <p class="mt-2 text-[13px] font-semibold text-[#2E7D4F]">
                                Осталось {{ $event['seats'] }}
                                {{ $event['seats'] == 1 ? 'место' : ($event['seats'] < 5 ? 'места' : 'мест') }}
                            </p>
                            <a href="{{ route('events.show', $event['id']) }}"
                               class="mt-5 inline-flex rounded-[10px] bg-[#2E7D4F] px-5 py-2.5 text-[13px] font-semibold text-white hover:bg-[#1B5E3A]">
                                Записаться
                            </a>
                        </div>
                    </article>
                @empty
                    <p class="col-span-full py-16 text-center text-[#6B6B6B]">Мероприятий пока нет</p>
                @endforelse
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
