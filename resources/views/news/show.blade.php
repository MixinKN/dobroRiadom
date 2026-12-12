
@extends('layouts.app')

@section('title', ($news['title'] ?? 'Новость') . ' — Добро рядом')

@section('content')

    <div class="min-h-screen bg-[#F7F6F3] text-[#1A1A1A]">

        {{-- Header --}}
        <header class="sticky top-0 z-50 w-full border-b border-[#E0E0E0] bg-white">
            <div class="mx-auto flex h-[72px] max-w-[1440px] items-center justify-between px-6 lg:px-10">
                <a href="{{ url('/') }}" class="text-[22px] font-bold text-[#2E7D4F]">Добро рядом</a>

                <nav class="hidden items-center gap-8 md:flex">
                    <a href="{{ route('events.index') }}" class="text-[15px] text-[#1A1A1A] hover:text-[#2E7D4F]">Мероприятия</a>
                    <a href="{{ route('news.index') }}" class="text-[15px] font-medium text-[#2E7D4F]">Новости</a>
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
            <div class="mx-auto max-w-[900px]">

                <a href="{{ route('news.index') }}" class="text-[14px] font-semibold text-[#2E7D4F] hover:underline">
                    ← Все новости
                </a>

                <p class="mt-6 text-[14px] text-[#6B6B6B]">{{ $news->published_at->format('d.m.Y') }}</p>
                <h1 class="mt-2 text-[32px] font-bold leading-tight text-[#1A1A1A] md:text-[36px]">
                    {{ $news['title'] }}
                </h1>

                {{-- Обложка --}}
                <div class="mt-8 flex h-[400px] items-center justify-center overflow-hidden rounded-2xl bg-[#2E7D4F]">
                    <x-public-photo :article="$news" :alt="'Обложка: '.$news->title" class="h-full w-full object-cover">
                        <span class="text-[16px] text-white/80">Фото пока нет</span>
                    </x-public-photo>
                </div>

                {{-- О мероприятии --}}
                <section class="mt-10">
                    <h2 class="text-[20px] font-semibold text-[#1A1A1A]">Материал</h2>
                    <p class="mt-4 text-[15px] leading-relaxed text-[#1A1A1A]">
                        {{ $news->content }}
                    </p>
                    <x-public-photo :article="$news" kind="infographic" :alt="'Инфографика итогов года: '.$news->title" loading="lazy" class="mt-4 rounded-xl" />
                    @if ($news->canShowPublishedMedia() && \App\Actions\ManageMedia::managed($news->video) && Storage::disk('media')->exists($news->video))
                        <video class="mt-4 w-full rounded-xl" controls preload="metadata" aria-label="Видео: {{ $news->title }}">
                            <source src="{{ route('media.news', [$news, 'video']) }}" type="video/mp4">
                        </video>
                    @endif
                </section>

                @if ($news->event)
                <section class="mt-10">
                    <h2 class="text-[20px] font-semibold text-[#1A1A1A]">Когда и где</h2>
                    <div class="mt-4 rounded-2xl bg-white p-6 shadow-[0_4px_16px_rgba(0,0,0,0.06)]">
                        <a href="{{ route('events.show', $news->event) }}">{{ $news->event->title }}</a>
                        <p class="text-[15px] text-[#1A1A1A]">📅  {{ $news->event->start_at->format('d.m.Y H:i') }}</p>
                        <p class="mt-3 text-[15px] text-[#1A1A1A]">📍  {{ $news->event->address }}</p>
                        @foreach ($news->event->photos as $photo)
                            <x-public-photo :photo="$photo" :alt="$photo->caption ?: $news->event->title" loading="lazy" class="mt-4 rounded-xl" />
                        @endforeach
                    </div>
                </section>

                @endif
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
