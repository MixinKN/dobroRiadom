<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EventController extends Controller
{
    public function show($id)
    {
        // Пока демо-данные внутри blade; позже — из БД
        return view('events.show', ['event' => [
            'id' => $id,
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
        ]]);
    }

    public function register(Request $request, $id)
    {
        // позже: запись в event_registrations
        return back()->with('success', 'Вы записаны на мероприятие');
    }
}
