<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $event->title }}</title>
</head>
<body>
    <h1>{{ $event->title }}</h1>
    <a href="{{ url('/events/'.$event->id.'/participants') }}">View Participants</a>

    
    <div>
        <strong>Category:</strong> {{ $event->category->name ?? 'N/A' }}
    </div>
    
    <div>
        <strong>Date:</strong> {{ $event->event_date }}
    </div>
    
    <div>
        <strong>Price:</strong> {{ $event->price }}
    </div>
    
    <div>
        <strong>Quota:</strong> {{ $event->quota }}
    </div>

    <div>
        <strong>Description:</strong>
        <p>{{ $event->description }}</p>
    </div>
    
    <hr>
    
    <h3>Register for Event</h3>
    <form action="/events/{{ $event->id }}/register" method="POST">
        @csrf
        <div>
            <label for="name">Name:</label>
            <input type="text" name="name" id="name" required>
        </div>
        <div>
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" required>
        </div>
        <div>
            <label for="phone">Phone:</label>
            <input type="text" name="phone" id="phone" required>
        </div>
        <button type="submit">Daftar Event</button>
    </form>

    <br>
    <a href="/events">Back to Events</a>

    @if(session('success'))
    <div style="color:green">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div style="color:red">{{ session('error') }}</div>
@endif

@if($event->quota <= 0)
    <div style="color:red; font-weight:bold;">
        Maaf, quota untuk event ini sudah penuh.
    </div>
@else
    <form action="/events/{{ $event->id }}/register" method="POST">
        @csrf
        <!-- form fields -->
    </form>
@endif

</body>
</html>
