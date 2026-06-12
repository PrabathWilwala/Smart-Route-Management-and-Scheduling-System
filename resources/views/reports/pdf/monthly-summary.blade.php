<!DOCTYPE html>

<html>
<head>
<meta charset="utf-8">
<title>Monthly Summary Report</title>

<style>
body{
font-family:Arial,sans-serif;
font-size:12px;
}

table{
width:100%;
border-collapse:collapse;
margin-top:20px;
}

th,td{
border:1px solid #000;
padding:8px;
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
Monthly Summary Report
</h2>

<table>

<tr>
<th>Total Drivers</th>
<td>{{ $totalDrivers }}</td>
</tr>

<tr>
<th>Total Vehicles</th>
<td>{{ $totalVehicles }}</td>
</tr>

<tr>
<th>Total Routes</th>
<td>{{ $totalRoutes }}</td>
</tr>

<tr>
<th>Total Schedules</th>
<td>{{ $totalSchedules }}</td>
</tr>

<tr>
<th>Completed Trips</th>
<td>{{ $completedTrips }}</td>
</tr>

<tr>
<th>Total Fuel Cost</th>
<td>Rs. {{ number_format($totalFuelCost,2) }}</td>
</tr>

<tr>
<th>Total Maintenance Cost</th>
<td>Rs. {{ number_format($totalMaintenanceCost,2) }}</td>
</tr>

<tr>
    <td>On Time Trips</td>
    <td>{{ $onTimeTrips }}</td>
</tr>

<tr>
    <td>Delayed Trips</td>
    <td>{{ $delayedTrips }}</td>
</tr>

<tr>
    <td>Cancelled Trips</td>
    <td>{{ $cancelledTrips }}</td>
</tr>

</table>

</body>
</html>
