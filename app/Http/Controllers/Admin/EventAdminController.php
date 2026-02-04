<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ParticipantsExport;

class EventAdminController extends Controller
{
    // Tampilkan semua event
    public function index()
    {
        $events = Event::with('category')->get();
        return view('admin.events.index', compact('events'));
    }

    // Tampilkan daftar peserta event
    public function participants(Event $event)
    {
        // Ambil peserta terkait
        $participants = $event->participants; 
        return view('admin.events.participants', compact('event', 'participants'));
    }

    // Export peserta ke Excel
    public function exportParticipants(Event $event)
    {
        return Excel::download(
            new ParticipantsExport($event->participants),
            $event->title . '_participants.xlsx'
        );
    }

    // Tampilkan form edit quota
    public function edit(Event $event)
    {
        return view('admin.events.edit', compact('event'));
    }

    // Proses update quota
    public function update(Request $request, Event $event)
    {
        $request->validate([
            'quota' => 'required|integer|min:0'
        ]);

        $event->quota = $request->quota;
        $event->save();

        return redirect('/admin/events')->with('success', 'Quota berhasil diperbarui');
    }
}
