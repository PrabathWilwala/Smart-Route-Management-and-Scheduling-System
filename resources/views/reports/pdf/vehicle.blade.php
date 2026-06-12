<!DOCTYPE html>

<html>
<head>
<meta charset="utf-8">
<title>Vehicle Report</title>

<style>
body{font-family:Arial,sans-serif;font-size:12px;}
table{width:100%;border-collapse:collapse;}
th,td{border:1px solid #000;padding:6px;}
th{background:#f0f0f0;}
h1,h2{text-align:center;}
</style>

</head>
<body>

<h1>Smart Route Management and Scheduling System</h1>

<h2>Vehicle Report</h2>

<table>

<thead>
<tr>
<th>Registration No</th>
<th>Type</th>
<th>Brand</th>
<th>Model</th>
<th>Status</th>
<th>Trips</th>
<th>Fuel Records</th>
<th>Maintenance Records</th>
</tr>
</thead>

<tbody>

@foreach($vehicles as $vehicle)

<tr>

<td>{{ $vehicle->registration_no }}</td>

<td>{{ $vehicle->vehicle_type }}</td>

<td>{{ $vehicle->brand }}</td>

<td>{{ $vehicle->model }}</td>

<td>{{ $vehicle->status }}</td>

<td>{{ $vehicle->schedules->count() }}</td>

<td>{{ $vehicle->fuelLogs->count() }}</td>

<td>{{ $vehicle->maintenanceLogs->count() }}</td>

</tr>

@endforeach

</tbody>

</table>

</body>
</html>
