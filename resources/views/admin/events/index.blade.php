@extends('admin.layouts.app')

@section('title', 'Events List')

@section('content')
<h1 class="text-2xl font-bold mb-4">Events List</h1>

<table class="min-w-full bg-white shadow-md rounded mb-6">
    <thead>
        <tr class="bg-gray-200 text-left">
            <th class="px-4 py-2">Title</th>
            <th class="px-4 py-2">Category</th>
            <th class="px-4 py-2">Quota</th>
            <th class="px-4 py-2">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($events as $event)
        <tr class="border-t">
            <td class="px-4 py-2">{{ $event->title }}</td>
            <td class="px-4 py-2">{{ $event->category->name ?? 'N/A' }}</td>
            <td class="px-4 py-2">{{ $event->quota }}</td>
            <td class="px-4 py-2 space-x-2">
                <a href="{{ url('/admin/events/'.$event->id.'/participants') }}" class="bg-blue-500 text-white px-2 py-1 rounded">Participants</a>
                <a href="{{ url('/admin/events/'.$event->id.'/edit') }}" class="bg-yellow-500 text-white px-2 py-1 rounded">Edit Quota</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
