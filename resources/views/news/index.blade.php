
@extends('layouts.app')

@section('title', 'Новости — Добро рядом')

@section('content')
    @php
        $newsItems = $newsItems ?? [
            [
                'id' => 1,
                'title' => 'Итоги ноября: 860 часов добра',
                'date' => '5 ноября 2026',
                'excerpt' => 'За месяц волонтёры провели 18 мероприятий и помогли тысячам людей.',
                'image' => null,
            ],
            [
                'id' => 2,
                'title' => 'Открыт набор на декабрьские акции',
                'date' => '10 ноября 2026',
                'excerpt' => 'Записывайтесь на экологические и социальные мероприятия декабря.',
                'image' => null,
            ],
            [
                'id' => 3,
                'title' => 'Фотоотчёт: уборка парка «Сокольники»',
                'date' => '28 октября 2026',
                'excerpt' => '40 волонтёров собрали более 200 мешков мусора за один день.',
                'image' => null,
            ],
            [
                'id' => 4,
                'title' => 'Новые партнёры центра',
                'date' => '20 октября 2026',
                'excerpt' => 'К нам присоединились Фонд «Помощь» и ВУЗ «Дружба».',
                'image' => null,
            ],
            [
                'id' => 5,
                'title' => 'Благодарственные письма за октябрь',
                'date' => '15 октября 2026',
                'excerpt' => 'Волонтёры с 20+ часами получили официальные благодарности.',
                'image' => null,
            ],
            [
                'id' => 6,
                'title' => 'Как записаться на первое мероприятие',
                'date' => '1 октября 2026',
                'excerpt' => 'Краткая инструкция для новых волонтёров центра «Добро рядом».',
                'image' => null,
            ],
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
            <h1 class="text-[32px] font-bold text-[#1A1A1A]">Новости</h1>
            <p class="mt-2 text-[15px] text-[#6B6B6B]">Все материалы волонтёрского центра</p>

            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($newsItems as $item)
                    <article class="overflow-hidden rounded-2xl bg-white shadow-[0_4px_16px_rgba(0,0,0,0.08)]">
                        <div class="h-[180px] bg-[#2E7D4F]">
                            @if (!empty($item['image']))
                                <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" class="h-full w-full object-cover">
                            @endif
                        </div>
                        <div class="p-5">
                            <p class="text-[13px] text-[#6B6B6B]">{{ $item['date'] }}</p>
                            <h2 class="mt-2 text-[16px] font-semibold leading-snug text-[#1A1A1A]">
                                {{ $item['title'] }}
                            </h2>
                            @if (!empty($item['excerpt']))
                                <p class="mt-3 text-[14px] leading-relaxed text-[#6B6B6B]">
                                    {{ $item['excerpt'] }}
                                </p>
                            @endif
                            <a href="{{ route('news.show', $item['id']) }}"
                               class="mt-4 inline-block text-[14px] font-semibold text-[#2E7D4F] hover:underline">
                                Читать →
                            </a>
                        </div>
                    </article>
                @empty
                    <p class="col-span-full py-16 text-center text-[#6B6B6B]">Новостей пока нет</p>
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
