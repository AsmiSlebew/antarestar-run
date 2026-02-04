@extends('admin.layouts.app')

@section('title', 'Edit Event Quota')

@section('content')
<h1 class="text-2xl font-bold mb-4">Edit Quota for "{{ $event->title }}"</h1>

 <form action="/admin/events/{{ $event->id }}/update" method="POST" class="bg-white p-4 shadow-md rounded w-full max-w-md">
    @csrf
    <div class="mb-4">
        <label class="block mb-2 font-bold" for="quota">Quota</label>
        <input type="number" name="quota" id="quota" value="{{ $event->quota }}" required class="w-full border px-3 py-2 rounded">
        @error('quota')
            <div class="text-red-500 mt-1">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Update Quota</button>
</form>

<a href="{{ url('/admin/events') }}" class="inline-block mt-4 bg-gray-500 text-white px-3 py-1 rounded">Back to Events</a>
@endsection