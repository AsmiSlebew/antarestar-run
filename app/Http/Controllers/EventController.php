<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ParticipantsExport;

class EventController extends Controller
{
    // Tampilkan semua event
    public function index()
    {
        $events = Event::with('category')->get();
        return view('events.index', compact('events'));
    }

    // Tampilkan detail event
    public function show(Event $event)
    {
        $event->load('category');
        return view('events.show', compact('event'));
    }

    // Registrasi peserta
    public function register(Request $request, Event $event)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
        ]);

        if ($event->quota <= 0) {
            return back()->with('error', 'Quota habis');
        }

        // Buat peserta baru
        $event->participants()->create($request->all());

        // Kurangi quota
        $event->decrement('quota');

        return back()->with('success', 'Berhasil mendaftar');
    }

    // Tampilkan daftar peserta sebuah event
    public function participants(Event $event)
    {
        // Kirim peserta dan info event ke view
        return view('events.participants', [
            'participants' => $event->participants,
            'event' => $event
        ]);
    }

    // Export peserta ke Excel
    public function exportParticipants(Event $event)
    {
        return Excel::download(new ParticipantsExport($event), $event->title . '_participants.xlsx');
    }
}
