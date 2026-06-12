<x-app-layout>

<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Reports Dashboard
    </h2>

    <a href="{{ route('reports.monthly-summary.pdf') }}"
   class="bg-red-600 text-white p-6 rounded shadow text-center">

    Monthly Summary PDF

</a>
</x-slot>

<div class="py-6">
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

<a href="{{ route('reports.schedules') }}"
class="bg-white p-6 rounded shadow">
Schedule Report
</a>

<a href="{{ route('reports.drivers') }}"
class="bg-white p-6 rounded shadow">
Driver Report
</a>

<a href="{{ route('reports.vehicles') }}"
class="bg-white p-6 rounded shadow">
Vehicle Report
</a>

<a href="{{ route('reports.fuel') }}"
class="bg-white p-6 rounded shadow">
Fuel Report
</a>

<a href="{{ route('reports.maintenance') }}"
class="bg-white p-6 rounded shadow">
Maintenance Report
</a>

</div>

</div>
</div>

</x-app-layout>