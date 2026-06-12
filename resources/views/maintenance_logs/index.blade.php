<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Maintenance Logs
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto">

            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow rounded p-6">

                <div class="flex justify-between mb-4">
                    <h3 class="font-bold text-lg">
                        Maintenance History
                    </h3>

                    <a href="{{ route('maintenance-logs.create') }}"
                       class="bg-blue-600 text-white px-4 py-2 rounded">
                        Add Maintenance Log
                    </a>
                </div>

                <table class="w-full border">

                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border p-2">Vehicle</th>
                            <th class="border p-2">Type</th>
                            <th class="border p-2">Date</th>
                            <th class="border p-2">Cost</th>
                            <th class="border p-2">Next Service</th>
                            <th class="border p-2">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($maintenanceLogs as $log)

                        <tr>

                            <td class="border p-2">
                                {{ $log->vehicle->registration_no }}
                            </td>

                            <td class="border p-2">
                                {{ $log->maintenance_type }}
                            </td>

                            <td class="border p-2">
                                {{ $log->maintenance_date }}
                            </td>

                            <td class="border p-2">
                                {{ $log->cost }}
                            </td>

                            <td class="border p-2">
                                {{ $log->next_service_date }}
                            </td>

                            <td class="border p-2">

                                <div class="flex gap-2">

                                    <a href="{{ route('maintenance-logs.edit', $log->id) }}"
                                       class="bg-yellow-500 text-dark px-3 py-1 rounded">
                                        Edit
                                    </a>

                                    <form action="{{ route('maintenance-logs.destroy', $log->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete Maintenance Log?')">

                                        @csrf
                                        @method('DELETE')

                                        <button class="bg-red-600 text-dark px-3 py-1 rounded">
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center p-4">
                                No maintenance logs available.
                            </td>
                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>
    </div>
</x-app-layout>