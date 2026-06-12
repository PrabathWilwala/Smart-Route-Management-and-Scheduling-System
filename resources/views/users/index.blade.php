<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            User Management
        </h2>
    </x-slot>


<div class="py-6">
    <div class="max-w-7xl mx-auto">

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow rounded-lg p-6">

            <div class="flex justify-between mb-6">

                <h3 class="text-lg font-bold">
                    Users
                </h3>

                <a href="{{ route('users.create') }}"
                   class="bg-blue-600 text-white px-4 py-2 rounded">
                    Add User
                </a>

            </div>

            <table class="min-w-full border">

                <thead class="bg-gray-100">
                    <tr>
                        <th class="border p-2">Name</th>
                        <th class="border p-2">Email</th>
                        <th class="border p-2">Role</th>
                        <th class="border p-2">Actions</th>
                    </tr>
                </thead>

                <tbody>

                @foreach($users as $user)

                    <tr>

                        <td class="border p-2">
                            {{ $user->name }}
                        </td>

                        <td class="border p-2">
                            {{ $user->email }}
                        </td>

                        <td class="border p-2">
                            {{ $user->roles->first()?->name }}
                        </td>

                        <td class="border p-2">

                            <div class="flex gap-2">

                                <a href="{{ route('users.edit',$user->id) }}"
                                   class="bg-yellow-500 text-white px-3 py-1 rounded">
                                    Edit
                                </a>

                                <form action="{{ route('users.destroy',$user->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Delete this user?')">

                                    @csrf
                                    @method('DELETE')

                                    <button class="bg-red-600 text-white px-3 py-1 rounded">
                                        Delete
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>

    </div>
</div>


</x-app-layout>
