<!DOCTYPE html>

<html>
<head>
<meta charset="utf-8">
<title>Maintenance Report</title>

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

<h2>Maintenance Report</h2>

<table>

<thead>
<tr>
<th>Date</th>
<th>Vehicle</th>
<th>Maintenance Type</th>
<th>Cost</th>
<th>Next Service Date</th>
</tr>
</thead>

<tbody>

@foreach($maintenanceLogs as $maintenance)

<tr>

<td>{{ $maintenance->maintenance_date }}</td>

<td>{{ $maintenance->vehicle->registration_no ?? '' }}</td>

<td>{{ $maintenance->maintenance_type }}</td>

<td>Rs. {{ number_format($maintenance->cost,2) }}</td>

<td>{{ $maintenance->next_service_date }}</td>

</tr>

@endforeach

</tbody>

</table>

</body>
</html>
