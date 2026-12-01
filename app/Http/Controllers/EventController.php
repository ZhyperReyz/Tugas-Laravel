<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EventController extends Controller
{
    /**
     * Display list of events.
     */
    public function index(): View
    {
        $events = Event::latest()->paginate(12);

        return view('events.index', compact('events'));
    }

    /**
     * Display event detail and booking form.
     */
    public function show(string $id): View
    {
        $event = Event::findOrFail($id);

        return view('events.show', compact('event'));
    }
}
