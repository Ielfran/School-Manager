<x-informationlayout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Exams Information') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 space-y-4">

                <!-- Search Form -->
                <form method="GET" action="{{ route('information.seeExam') }}" class="flex space-x-2">
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') ?? '' }}" 
                        placeholder="Search by Exam Title"
                        class="border rounded px-4 py-2 w-full"
                    >
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        Search
                    </button>
                </form>

                <!-- Exams Table -->
                <table class="table-auto border-collapse border border-gray-400 w-full">
                    <thead>
                        <tr class="bg-gray-200 dark:bg-gray-700">
                            <th class="border px-4 py-2">Exam Title</th>
                            <th class="border px-4 py-2">Class ID</th>
                            <th class="border px-4 py-2">Section</th>
                            <th class="border px-4 py-2">Exam Date</th>
                            <th class="border px-4 py-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($exams as $exam)
                            <tr>
                                <td class="border px-4 py-2">{{ $exam->title }}</td>
                                <td class="border px-4 py-2">{{ $exam->classroom->class_id ?? 'N/A' }}</td>
                                <td class="border px-4 py-2">{{ $exam->classroom->section ?? 'N/A' }}</td>
                                <td class="border px-4 py-2">{{ $exam->exam_date }}</td>
                                <td class="border px-4 py-2">
                                    <a href="{{ route('information.showExam.show', $exam->id) }}" class="text-blue-600 hover:underline">
                                       View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center border px-4 py-2">No exams found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>
