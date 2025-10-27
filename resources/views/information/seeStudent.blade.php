{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Students Information') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="table-auto border-collapse border border-gray-400 w-full">
                    <thead>
                        <tr class="bg-gray-200 dark:bg-gray-700">
                            <th class="border px-4 py-2">Student Number</th>
                            <th class="border px-4 py-2">Gender</th>
                            <th class="border px-4 py-2">Date of Birth</th>
                            <th class="border px-4 py-2">Phone</th>
                            <th class="border px-4 py-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($students as $student)
                            <tr>
                                <td class="border px-4 py-2">{{ $student->student_number }}</td>
                                <td class="border px-4 py-2">{{ ucfirst($student->gender) }}</td>
                                <td class="border px-4 py-2">{{ $student->date_of_birth }}</td>
                                <td class="border px-4 py-2">{{ $student->phone_number }}</td>
                                <td class="border px-4 py-2">
                                    <a href="{{ route('information.showStudent.show', $student->id) }}" 
                                       class="text-blue-600 hover:underline">
                                       View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout> --}}


<x-informationlayout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Students Information') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 space-y-4">
                
                <!-- Search Form -->
                <form method="GET" action="{{ route('information.seeStudent') }}" class="flex space-x-2">
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ $query ?? '' }}" 
                        placeholder="Search by Student Number"
                        class="border rounded px-4 py-2 w-full"
                    >
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        Search
                    </button>
                </form>

                <!-- Students Table -->
                <table class="table-auto border-collapse border border-gray-400 w-full">
                    <thead>
                        <tr class="bg-gray-200 dark:bg-gray-700">
                            <th class="border px-4 py-2">Student Number</th>
                            <th class="border px-4 py-2">Gender</th>
                            <th class="border px-4 py-2">Date of Birth</th>
                            <th class="border px-4 py-2">Phone</th>
                            <th class="border px-4 py-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($students as $student)
                            <tr>
                                <td class="border px-4 py-2">{{ $student->student_number }}</td>
                                <td class="border px-4 py-2">{{ ucfirst($student->gender) }}</td>
                                <td class="border px-4 py-2">{{ $student->date_of_birth }}</td>
                                <td class="border px-4 py-2">{{ $student->phone_number }}</td>
                                <td class="border px-4 py-2">
                                    <a href="{{ route('information.showStudent.show', $student->id) }}" 
                                       class="text-blue-600 hover:underline">
                                       View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center border px-4 py-2">No students found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                
            </div>
        </div>
    </div>
</x-app-layout>
