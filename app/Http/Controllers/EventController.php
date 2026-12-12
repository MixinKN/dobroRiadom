<?php

namespace App\Http\Controllers;

use App\Actions\EventParticipation;
use App\Livewire\EventCatalogue;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate(EventCatalogue::RULES, EventCatalogue::MESSAGES);

        return view('events.index');
    }

    public function show(Request $request, string $id): View
    {
        $event = Event::signupState($request->user('web')?->id)->with(['category', 'coverPhoto', 'photos', 'coordinator:id,name'])->findOrFail($id);

        return view('events.show', compact('event'));
    }

    public function register(Request $request, string $id, EventParticipation $actions): RedirectResponse
    {
        $actions->register($request->user(), $id);

        return redirect()->route('events.show', $id)->with('status', 'Вы записаны на мероприятие.');
    }

    public function cancel(Request $request, string $id, EventParticipation $actions): RedirectResponse
    {
        $actions->cancelRegistration($request->user(), $id);

        return redirect()->route('cabinet')->with('status', 'Запись отменена.');
    }
}
