
@extends('layouts.app')

@section('title', 'Страница не найдена — Добро рядом')

@section('content')
    <div class="flex min-h-screen flex-col bg-[#F7F6F3] text-[#1A1A1A]">

        {{-- Header --}}
        <header class="w-full border-b border-[#E0E0E0] bg-white">
            <div class="mx-auto flex h-[72px] max-w-[1440px] items-center justify-between px-6 lg:px-10">
                <a href="{{ url('/') }}" class="text-[22px] font-bold text-[#2E7D4F]">Добро рядом</a>
                <nav class="hidden items-center gap-8 md:flex">
                    <a href="{{ route('events.index') }}" class="text-[15px] text-[#1A1A1A] hover:text-[#2E7D4F]">Мероприятия</a>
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

        {{-- Контент 404 --}}
        <main class="flex flex-1 flex-col items-center justify-center px-6 py-20 text-center">
            <p class="text-[120px] font-bold leading-none text-[#2E7D4F] md:text-[160px]">404</p>
            <h1 class="mt-6 text-[28px] font-bold text-[#1A1A1A] md:text-[32px]">Страница не найдена</h1>
            <p class="mt-4 max-w-md text-[15px] leading-relaxed text-[#6B6B6B]">
                Возможно, она была удалена или вы перешли по неверной ссылке
            </p>
            <div class="mt-10 flex flex-wrap items-center justify-center gap-4">
                <a href="{{ url('/') }}"
                   class="rounded-xl bg-[#2E7D4F] px-8 py-3.5 text-[15px] font-semibold text-white transition hover:bg-[#1B5E3A]">
                    На главную
                </a>
                <a href="{{ route('events.index') }}"
                   class="rounded-xl border-2 border-[#2E7D4F] px-8 py-3.5 text-[15px] font-semibold text-[#2E7D4F] transition hover:bg-[#E8F5E9]">
                    Мероприятия
                </a>
            </div>
        </main>

        {{-- Footer --}}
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
