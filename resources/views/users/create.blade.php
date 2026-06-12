<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Create User
        </h2>
    </x-slot>


<div class="py-6">
    <div class="max-w-4xl mx-auto">

        <div class="bg-white shadow rounded-lg p-6">

            <form action="{{ route('users.store') }}" method="POST">

                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <div>
                        <label class="block mb-1 font-medium">
                            Name
                        </label>

                        <input type="text"
                               name="name"
                               value="{{ old('name') }}"
                               class="w-full border rounded p-2"
                               required>
                    </div>

                    <div>
                        <label class="block mb-1 font-medium">
                            Email
                        </label>

                        <input type="email"
                               name="email"
                               value="{{ old('email') }}"
                               class="w-full border rounded p-2"
                               required>
                    </div>

                    <div>
                        <label class="block mb-1 font-medium">
                            Password
                        </label>

                        <input type="password"
                               name="password"
                               class="w-full border rounded p-2"
                               required>
                    </div>

                    <div>
                        <label class="block mb-1 font-medium">
                            Role
                        </label>

                        <select name="role"
                                class="w-full border rounded p-2"
                                required>

                            <option value="">
                                Select Role
                            </option>

                            @foreach($roles as $role)

                                <option value="{{ $role->name }}">
                                    {{ $role->name }}
                                </option>

                            @endforeach

                        </select>
                    </div>

                </div>

                <div class="mt-6">

                    <button type="submit"
                            class="bg-blue-600 text-white px-4 py-2 rounded">
                        Save User
                    </button>

                    <a href="{{ route('users.index') }}"
                       class="bg-gray-500 text-white px-4 py-2 rounded ml-2">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>
</div>


</x-app-layout>
