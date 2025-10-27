<x-informationlayout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Student Details') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <p><strong>Student Number:</strong> {{ $student->student_number }}</p>
                <p><strong>Gender:</strong> {{ ucfirst($student->gender) }}</p>
                <p><strong>Date of Birth:</strong> {{ $student->date_of_birth }}</p>
                <p><strong>Address:</strong> {{ $student->address }}</p>
                <p><strong>Phone:</strong> {{ $student->phone_number }}</p>
            </div>

            <div class="mt-4">
                <a href="{{ route('information.seeStudent') }}" class="text-blue-600 hover:underline">
                    ← Back to Students
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
