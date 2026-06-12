<!DOCTYPE html>

<html>

<head>

```
<meta charset="utf-8">

<title>
    Schedule Report
</title>

<style>

    body {
        font-family: Arial, sans-serif;
        font-size: 12px;
    }

    h1 {
        text-align: center;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th,
    td {
        border: 1px solid #000;
        padding: 6px;
    }

    th {
        background: #f0f0f0;
    }

</style>
```

</head>

<body>

```
<h1>
    Smart Route Management and Scheduling System
</h1>

<h2>
    Schedule Report
</h2>

<table>

    <thead>

        <tr>

            <th>Date</th>
            <th>Route</th>
            <th>Driver</th>
            <th>Vehicle</th>
            <th>Departure</th>
            <th>Arrival</th>
            <th>Status</th>
            <th>Trip Status</th>

        </tr>

    </thead>

    <tbody>

        @foreach($schedules as $schedule)

        <tr>

            <td>{{ $schedule->schedule_date }}</td>

            <td>
                {{ $schedule->route->route_name ?? '' }}
            </td>

            <td>
                {{ $schedule->driver->full_name ?? '' }}
            </td>

            <td>
                {{ $schedule->vehicle->registration_no ?? '' }}
            </td>

            <td>
                {{ $schedule->departure_time }}
            </td>

            <td>
                {{ $schedule->arrival_time }}
            </td>

            <td>
                {{ $schedule->status }}
            </td>
            
            <td>{{ $schedule->trip_status }}</td>

        </tr>

        @endforeach

    </tbody>

</table>
```

</body>

</html>
