<x-informationlayout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Classrooms Information') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 space-y-4">

                <!-- Search Form -->
                <form method="GET" action="{{ route('information.seeClassroom') }}" class="flex space-x-2">
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') ?? '' }}" 
                        placeholder="Search by Classroom Name"
                        class="border rounded px-4 py-2 w-full"
                    >
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        Search
                    </button>
                </form>

                <!-- Classrooms Table -->
                <table class="table-auto border-collapse border border-gray-400 w-full">
                    <thead>
                        <tr class="bg-gray-200 dark:bg-gray-700">
                            <th class="border px-4 py-2">Classroom Name</th>
                            <th class="border px-4 py-2">Assigned Teacher</th>
                            <th class="border px-4 py-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($classrooms as $classroom)
                            <tr>
                                <td class="border px-4 py-2">{{ $classroom->name }}</td>
                                <td class="border px-4 py-2">{{ $classroom->teacher->employee_number ?? 'N/A' }}</td>
                                <td class="border px-4 py-2">
                                    <a href="{{ route('information.showClassroom.show', $classroom->id) }}" 
                                       class="text-blue-600 hover:underline">
                                       View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center border px-4 py-2">No classrooms found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>
