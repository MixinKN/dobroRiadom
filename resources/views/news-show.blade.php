
@extends('layouts.app')

@section('title', ($news['title'] ?? 'Новость') . ' — Добро рядом')

@section('content')
    @php
        $news = $news ?? [
            'title' => 'Итоги ноября: 860 часов добра',
            'date' => '5 ноября 2026',
            'cover' => null,
            'body' => 'В ноябре волонтёры центра «Добро рядом» провели 18 мероприятий: экологические акции, помощь приютам и социальные выезды. Суммарно отработано 860 часов. В акциях приняли участие более 200 человек.',
            'when' => 'Ноябрь 2026',
            'where' => 'Москва и область · 12 площадок',
            'participants' => [
                ['name' => 'Анна С.', 'photo' => null],
                ['name' => 'Игорь К.', 'photo' => null],
                ['name' => 'Мария Л.', 'photo' => null],
                ['name' => 'Сергей П.', 'photo' => null],
                ['name' => 'Елена В.', 'photo' => null],
            ],
            'participants_extra' => 195,
            'photos' => [],
            'thanks' => 'Спасибо координаторам Марии К. и Дмитрию С. за организацию выездов, партнёру — приюту «Друг» — за тёплый приём, а также всем волонтёрам, которые нашли время помочь.',
        ];
    @endphp

    <div class="min-h-screen bg-[#F7F6F3] text-[#1A1A1A]">

        {{-- Header --}}
        <header class="sticky top-0 z-50 w-full border-b border-[#E0E0E0] bg-white">
            <div class="mx-auto flex h-[72px] max-w-[1440px] items-center justify-between px-6 lg:px-10">
                <a href="{{ url('/') }}" class="text-[22px] font-bold text-[#2E7D4F]">Добро рядом</a>

                <nav class="hidden items-center gap-8 md:flex">
                    <a href="{{ route('events.index') }}" class="text-[15px] text-[#1A1A1A] hover:text-[#2E7D4F]">Мероприятия</a>
                    <a href="{{ route('news.index') }}" class="text-[15px] font-medium text-[#2E7D4F]">Новости</a>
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

        <main class="mx-auto max-w-[1440px] px-6 py-10 lg:px-10">
            <div class="mx-auto max-w-[900px]">

                <a href="{{ route('news.index') }}" class="text-[14px] font-semibold text-[#2E7D4F] hover:underline">
                    ← Все новости
                </a>

                <p class="mt-6 text-[14px] text-[#6B6B6B]">{{ $news['date'] }}</p>
                <h1 class="mt-2 text-[32px] font-bold leading-tight text-[#1A1A1A] md:text-[36px]">
                    {{ $news['title'] }}
                </h1>

                {{-- Обложка --}}
                <div class="mt-8 flex h-[400px] items-center justify-center overflow-hidden rounded-2xl bg-[#2E7D4F]">
                    @if (!empty($news['cover']))
                        <img src="{{ $news['cover'] }}" alt="{{ $news['title'] }}" class="h-full w-full object-cover">
                    @else
                        <span class="text-[16px] text-white/80">Фото с мероприятия</span>
                    @endif
                </div>

                {{-- О мероприятии --}}
                <section class="mt-10">
                    <h2 class="text-[20px] font-semibold text-[#1A1A1A]">О мероприятии</h2>
                    <p class="mt-4 text-[15px] leading-relaxed text-[#1A1A1A]">
                        {{ $news['body'] }}
                    </p>
                </section>

                {{-- Когда и где --}}
                <section class="mt-10">
                    <h2 class="text-[20px] font-semibold text-[#1A1A1A]">Когда и где</h2>
                    <div class="mt-4 rounded-2xl bg-white p-6 shadow-[0_4px_16px_rgba(0,0,0,0.06)]">
                        <p class="text-[15px] text-[#1A1A1A]">📅  {{ $news['when'] }}</p>
                        <p class="mt-3 text-[15px] text-[#1A1A1A]">📍  {{ $news['where'] }}</p>
                    </div>
                </section>

                {{-- Кто был --}}
                <section class="mt-10">
                    <h2 class="text-[20px] font-semibold text-[#1A1A1A]">Кто был</h2>
                    <div class="mt-5 flex flex-wrap items-end gap-6">
                        @foreach ($news['participants'] as $person)
                            <div class="flex w-[72px] flex-col items-center text-center">
                                <div class="flex h-[72px] w-[72px] items-center justify-center overflow-hidden rounded-full bg-[#2E7D4F] text-white">
                                    @if (!empty($person['photo']))
                                        <img src="{{ $person['photo'] }}" alt="{{ $person['name'] }}" class="h-full w-full object-cover">
                                    @else
                                        <span class="text-lg font-semibold">{{ mb_substr($person['name'], 0, 1) }}</span>
                                    @endif
                                </div>
                                <p class="mt-2 text-[13px] text-[#1A1A1A]">{{ $person['name'] }}</p>
                            </div>
                        @endforeach
                        @if (!empty($news['participants_extra']))
                            <p class="mb-6 text-[14px] font-semibold text-[#2E7D4F]">
                                + {{ $news['participants_extra'] }} волонтёров
                            </p>
                        @endif
                    </div>
                </section>

                {{-- Фотографии --}}
                <section class="mt-10">
                    <h2 class="text-[20px] font-semibold text-[#1A1A1A]">Фотографии с мероприятий</h2>
                    <div class="mt-5 grid grid-cols-2 gap-4 sm:grid-cols-4">
                        @php $photos = $news['photos'] ?? []; @endphp
                        @for ($i = 0; $i < 4; $i++)
                            <div class="flex aspect-[3/2] items-center justify-center overflow-hidden rounded-xl bg-[#2E7D4F]">
                                @if (!empty($photos[$i]))
                                    <img src="{{ $photos[$i] }}" alt="" class="h-full w-full object-cover">
                                @else
                                    <span class="text-xs text-white/70">Фото {{ $i + 1 }}</span>
                                @endif
                            </div>
                        @endfor
                    </div>
                </section>

                {{-- Особые благодарности --}}
                <section class="mt-10 mb-6">
                    <h2 class="text-[20px] font-semibold text-[#1A1A1A]">Особые благодарности</h2>
                    <div class="mt-4 rounded-2xl bg-[#E8F5E9] p-6">
                        <p class="text-[15px] leading-relaxed text-[#1A1A1A]">
                            {{ $news['thanks'] }}
                        </p>
                    </div>
                </section>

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
