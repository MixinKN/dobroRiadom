<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        // Пока демо-данные; потом — из БД
        $upcomingEvents = [
            [
                'id' => 1,
                'title' => 'Помощь приюту «Друг»',
                'date' => '12 ноя',
                'seats' => 7,
                'partner' => 'Приют «Друг»',
                'image' => null,
            ],
            [
                'id' => 2,
                'title' => 'Уборка парка Сокольники',
                'date' => '15 ноя',
                'seats' => 12,
                'partner' => 'Парк Сокольники',
                'image' => null,
            ],
            [
                'id' => 3,
                'title' => 'Детский праздник в центре',
                'date' => '20 ноя',
                'seats' => 3,
                'partner' => 'Детский дом №3',
                'image' => null,
            ],
        ];

        $latestNews = [
            [
                'id' => 1,
                'title' => 'Итоги ноября: 860 часов добра',
                'date' => '5 ноября 2026',
                'image' => null,
            ],
            [
                'id' => 2,
                'title' => 'Открыт набор на декабрьские акции',
                'date' => '10 ноября 2026',
                'image' => null,
            ],
            [
                'id' => 3,
                'title' => 'Фотоотчёт: уборка парка',
                'date' => '28 октября 2026',
                'image' => null,
            ],
        ];

        $stats = [
            ['value' => '1 240', 'label' => 'волонтёров'],
            ['value' => '8 560', 'label' => 'часов'],
            ['value' => '312', 'label' => 'мероприятий'],
            ['value' => '48', 'label' => 'городов'],
        ];

        $partners = [
            'Приют «Друг»',
            'ЭкоЦентр',
            'Детский дом №3',
            'Фонд «Помощь»',
            'Парк Сокольники',
            'ВУЗ «Дружба»',
        ];

        $featuredEvent = [
            'description' => 'В ноябре волонтёры центра «Добро рядом» провели 18 мероприятий: экологические акции, помощь приютам и социальные выезды. Суммарно отработано 860 часов.',
            'category' => 'Экология',
            'date' => '28 октября 2026',
            'location' => 'Москва · Парк Сокольники',
            'image' => null,
            'url' => route('events.index'),
        ];

        return view('home', compact(
            'upcomingEvents',
            'latestNews',
            'stats',
            'partners',
            'featuredEvent'
        ));
    }
}
