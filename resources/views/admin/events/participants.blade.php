@extends('admin.layouts.app')

@section('title', 'Participants')

@section('content')
<h1 class="text-2xl font-bold mb-4">Participants of "{{ $event->title }}"</h1>

<a href="{{ url('/admin/events') }}" class="bg-gray-500 text-white px-3 py-1 rounded mb-4 inline-block">Back to Events</a>
<a href="{{ url('/admin/events/'.$event->id.'/participants/export') }}" class="bg-green-500 text-white px-3 py-1 rounded mb-4 inline-block">Export Excel</a>

<table class="min-w-full bg-white shadow-md rounded">
    <thead>
        <tr class="bg-gray-200 text-left">
            <th class="px-4 py-2">Name</th>
            <th class="px-4 py-2">Email</th>
            <th class="px-4 py-2">Phone</th>
        </tr>
    </thead>
    <tbody>
        @foreach($participants as $participant)
        <tr class="border-t">
            <td class="px-4 py-2">{{ $participant->name }}</td>
            <td class="px-4 py-2">{{ $participant->email }}</td>
            <td class="px-4 py-2">{{ $participant->phone }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
