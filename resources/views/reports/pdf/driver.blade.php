<!DOCTYPE html>
<html>

<head>

<meta charset="utf-8">

<title>Driver Report</title>

<style>

body{
    font-family: Arial, sans-serif;
    font-size:12px;
}

table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    border:1px solid #000;
    padding:6px;
}

th{
    background:#f0f0f0;
}

h1,h2{
    text-align:center;
}

</style>

</head>

<body>

<h1>
Smart Route Management and Scheduling System
</h1>

<h2>
Driver Report
</h2>

<table>

<thead>

<tr>

<th>Employee No</th>
<th>Driver Name</th>
<th>License No</th>
<th>Status</th>
<th>Total Trips</th>

</tr>

</thead>

<tbody>

@foreach($drivers as $driver)

<tr>

<td>{{ $driver->employee_no }}</td>

<td>{{ $driver->full_name }}</td>

<td>{{ $driver->license_no }}</td>

<td>{{ $driver->status }}</td>

<td>{{ $driver->schedules->count() }}</td>

</tr>

@endforeach

</tbody>

</table>

</body>
</html>