
@extends('layouts.app')

@section('title', 'Вход — Добро рядом')

@section('content')
    <div class="min-h-screen flex bg-[#F7F6F3]">
        {{-- Левая панель --}}
        <aside class="hidden w-[560px] shrink-0 flex-col justify-center bg-[#2E7D4F] px-16 lg:flex">
            <a href="{{ url('/') }}" class="text-[32px] font-bold text-white">
                Добро рядом
            </a>
            <p class="mt-4 max-w-sm text-base leading-relaxed text-white/95">
                Войдите, чтобы записываться<br>
                на мероприятия и копить часы
            </p>
            <a href="{{ url('/') }}" class="mt-8 text-[15px] text-white/90 hover:text-white">
                ← На главную
            </a>
        </aside>

        {{-- Форма --}}
        <div class="flex flex-1 items-center justify-center px-6 py-12">
            <div class="w-full max-w-[520px] rounded-2xl bg-white p-10 shadow-[0_4px_24px_rgba(0,0,0,0.08)]">
                <h1 class="text-[28px] font-bold text-[#1A1A1A]">Вход</h1>
                @if (session('status')) <p role="status">{{ session('status') }}</p> @endif

                @if ($errors->any())
                    <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        <ul class="list-disc pl-4">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="mb-1.5 block text-[13px] text-[#6B6B6B]">Email</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="email"
                            placeholder="anna@mail.ru"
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
                            autocomplete="current-password"
                            placeholder="••••••••"
                            class="w-full rounded-xl border border-[#E0E0E0] bg-white px-4 py-3 text-[15px] text-[#1A1A1A] placeholder:text-[#9E9E9E] focus:border-[#2E7D4F] focus:outline-none focus:ring-1 focus:ring-[#2E7D4F]"
                        >
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="flex items-center gap-2 text-[13px] text-[#6B6B6B]">
                            <input type="checkbox" name="remember" class="rounded border-[#E0E0E0] text-[#2E7D4F] focus:ring-[#2E7D4F]">
                            Запомнить меня
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-[13px] font-medium text-[#2E7D4F] hover:underline">
                                Забыли пароль?
                            </a>
                        @else
                            <span class="text-[13px] font-medium text-[#2E7D4F]">Забыли пароль?</span>
                        @endif
                    </div>

                    <button
                        type="submit"
                        class="w-full rounded-xl bg-[#2E7D4F] py-3.5 text-[15px] font-semibold text-white transition hover:bg-[#1B5E3A]"
                    >
                        Войти
                    </button>
                </form>

                <p class="mt-6 text-center text-[14px] text-[#6B6B6B]">
                    Нет аккаунта?
                    <a href="{{ route('register') }}" class="font-semibold text-[#2E7D4F] hover:underline">
                        Зарегистрироваться
                    </a>
                </p>

                <a href="{{ url('/') }}" class="mt-6 block text-center text-[14px] text-[#6B6B6B] hover:text-[#2E7D4F] lg:hidden">
                    ← На главную
                </a>
            </div>
        </div>
    </div>
@endsection
