<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Add Driver
        </h2>
    </x-slot>

<div class="py-6">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

        <div class="bg-white shadow-sm rounded-lg p-6">

            <form action="{{ route('drivers.store') }}" method="POST">

                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <div>
                        <label class="block font-medium mb-1">
                            Employee Number
                        </label>

                        <input type="text"
                               name="employee_no"
                               class="w-full border rounded px-3 py-2"
                               required>

                        @error('employee_no')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block font-medium mb-1">
                            Full Name
                        </label>

                        <input type="text"
                               name="full_name"
                               class="w-full border rounded px-3 py-2"
                               required>

                        @error('full_name')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block font-medium mb-1">
                            NIC
                        </label>

                        <input type="text"
                               name="nic"
                               class="w-full border rounded px-3 py-2"
                               required>
                    </div>

                    <div>
                        <label class="block font-medium mb-1">
                            License Number
                        </label>

                        <input type="text"
                               name="license_no"
                               class="w-full border rounded px-3 py-2"
                               required>
                    </div>

                    <div>
                        <label class="block font-medium mb-1">
                            License Expiry
                        </label>

                        <input type="date"
                               name="license_expiry"
                               class="w-full border rounded px-3 py-2"
                               required>
                    </div>

                    <div>
                        <label class="block font-medium mb-1">
                            Phone
                        </label>

                        <input type="text"
                               name="phone"
                               class="w-full border rounded px-3 py-2">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block font-medium mb-1">
                            Address
                        </label>

                        <textarea name="address"
                                  rows="3"
                                  class="w-full border rounded px-3 py-2"></textarea>
                    </div>

                    <div>
                        <label class="block font-medium mb-1">
                            Status
                        </label>

                        <select name="status"
                                class="w-full border rounded px-3 py-2">

                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                            <option value="Suspended">Suspended</option>

                        </select>
                    </div>

                </div>

                <div class="mt-6 flex gap-3">

                    <button type="submit"
                            class="bg-gray-600 text-white px-4 py-2 rounded">
                        Save Driver
                    </button>

                    <a href="{{ route('drivers.index') }}"
                       class="bg-gray-500 text-white px-4 py-2 rounded">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>
</div>


</x-app-layout>
