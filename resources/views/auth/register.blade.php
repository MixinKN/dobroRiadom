
@extends('layouts.app')

@section('title', 'Регистрация — Добро рядом')

@section('content')
    <div class="min-h-screen flex bg-[#F7F6F3]">
        {{-- Левая панель --}}
        <aside class="hidden w-[560px] shrink-0 flex-col justify-center bg-[#2E7D4F] px-16 lg:flex">
            <a href="{{ url('/') }}" class="text-[32px] font-bold text-white">
                Добро рядом
            </a>
            <p class="mt-4 max-w-sm text-base leading-relaxed text-white/95">
                Создайте аккаунт волонтёра<br>
                и начните помогать
            </p>
            <a href="{{ url('/') }}" class="mt-8 text-[15px] text-white/90 hover:text-white">
                ← На главную
            </a>
        </aside>

        {{-- Форма --}}
        <div class="flex flex-1 items-center justify-center px-6 py-10">
            <div class="w-full max-w-[520px] rounded-2xl bg-white p-10 shadow-[0_4px_24px_rgba(0,0,0,0.08)]">
                <h1 class="text-[28px] font-bold text-[#1A1A1A]">Регистрация</h1>

                @if ($errors->any())
                    <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        <ul class="list-disc pl-4">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="mb-1.5 block text-[13px] text-[#6B6B6B]">Имя</label>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            autocomplete="name"
                            placeholder="Анна Смирнова"
                            class="w-full rounded-xl border border-[#E0E0E0] bg-white px-4 py-3 text-[15px] text-[#1A1A1A] placeholder:text-[#9E9E9E] focus:border-[#2E7D4F] focus:outline-none focus:ring-1 focus:ring-[#2E7D4F]"
                        >
                    </div>

                    <div>
                        <label for="email" class="mb-1.5 block text-[13px] text-[#6B6B6B]">Email</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autocomplete="email"
                            placeholder="anna@mail.ru"
                            class="w-full rounded-xl border border-[#E0E0E0] bg-white px-4 py-3 text-[15px] text-[#1A1A1A] placeholder:text-[#9E9E9E] focus:border-[#2E7D4F] focus:outline-none focus:ring-1 focus:ring-[#2E7D4F]"
                        >
                    </div>

                    <div>
                        <label for="phone" class="mb-1.5 block text-[13px] text-[#6B6B6B]">Телефон</label>
                        <input
                            id="phone"
                            type="tel"
                            name="phone"
                            value="{{ old('phone') }}"
                            autocomplete="tel"
                            placeholder="+7 (999) 123-45-67"
                            class="w-full rounded-xl border border-[#E0E0E0] bg-white px-4 py-3 text-[15px] text-[#1A1A1A] placeholder:text-[#9E9E9E] focus:border-[#2E7D4F] focus:outline-none focus:ring-1 focus:ring-[#2E7D4F]"
                        >
                    </div>

                    <div>
                        <label for="city" class="mb-1.5 block text-[13px] text-[#6B6B6B]">Город</label>
                        <input
                            id="city"
                            type="text"
                            name="city"
                            value="{{ old('city') }}"
                            placeholder="Москва"
                            class="w-full rounded-xl border border-[#E0E0E0] bg-white px-4 py-3 text-[15px] text-[#1A1A1A] placeholder:text-[#9E9E9E] focus:border-[#2E7D4F] focus:outline-none focus:ring-1 focus:ring-[#2E7D4F]"
                        >
                    </div>

                    <div>
                        <label for="password" class="mb-1.5 block text-[13px] text-[#6B6B6B]">Пароль</label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="new-password"
                            placeholder="••••••••"
                            class="w-full rounded-xl border border-[#E0E0E0] bg-white px-4 py-3 text-[15px] text-[#1A1A1A] placeholder:text-[#9E9E9E] focus:border-[#2E7D4F] focus:outline-none focus:ring-1 focus:ring-[#2E7D4F]"
                        >
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-1.5 block text-[13px] text-[#6B6B6B]">Повторите пароль</label>
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            required
                            autocomplete="new-password"
                            placeholder="••••••••"
                            class="w-full rounded-xl border border-[#E0E0E0] bg-white px-4 py-3 text-[15px] text-[#1A1A1A] placeholder:text-[#9E9E9E] focus:border-[#2E7D4F] focus:outline-none focus:ring-1 focus:ring-[#2E7D4F]"
                        >
                    </div>

                    <button
                        type="submit"
                        class="mt-2 w-full rounded-xl bg-[#2E7D4F] py-3.5 text-[15px] font-semibold text-white transition hover:bg-[#1B5E3A]"
                    >
                        Зарегистрироваться
                    </button>
                </form>

                <p class="mt-6 text-center text-[14px] text-[#6B6B6B]">
                    Уже есть аккаунт?
                    <a href="{{ route('login') }}" class="font-semibold text-[#2E7D4F] hover:underline">
                        Войти
                    </a>
                </p>

                <a href="{{ url('/') }}" class="mt-4 block text-center text-[14px] text-[#6B6B6B] hover:text-[#2E7D4F] lg:hidden">
                    ← На главную
                </a>
            </div>
        </div>
    </div>
@endsection
