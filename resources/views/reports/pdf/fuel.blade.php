<!DOCTYPE html>

<html>
<head>
<meta charset="utf-8">
<title>Fuel Report</title>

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

<h2>Fuel Report</h2>

<table>

<thead>
<tr>
<th>Date</th>
<th>Vehicle</th>
<th>Liters</th>
<th>Cost</th>
<th>Odometer</th>
</tr>
</thead>

<tbody>

@foreach($fuelLogs as $fuelLog)

<tr>

<td>{{ $fuelLog->fuel_date }}</td>

<td>{{ $fuelLog->vehicle->registration_no ?? '' }}</td>

<td>{{ $fuelLog->liters }}</td>

<td>Rs. {{ number_format($fuelLog->cost,2) }}</td>

<td>{{ $fuelLog->odometer }}</td>

</tr>

@endforeach

</tbody>

</table>

</body>
</html>
