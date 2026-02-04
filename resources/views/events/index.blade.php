<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events Index</title>
</head>
<body>
    <h1>Events List</h1>
    <table border="1">
        <thead>
            <tr>
                <th>Title</th>
                <th>Category Name</th>
                <th>Event Date</th>
                <th>Price</th>
                <th>Quota</th>
            </tr>
        </thead>
        <tbody>
            @foreach($events as $event)
                <tr>
                    <td>{{ $event->title }}</td>
                    <td>{{ $event->category->name ?? 'N/A' }}</td>
                    <td>{{ $event->event_date }}</td>
                    <td>{{ $event->price }}</td>
                    <td>{{ $event->quota }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
