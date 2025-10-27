<x-informationlayout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Teacher Details') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <p><strong>Employee Number:</strong> {{ $teacher->employee_number }}</p>
                <p><strong>Department:</strong> {{ $teacher->department ?? 'N/A' }}</p>
                <p><strong>Phone:</strong> {{ $teacher->phone ?? 'N/A' }}</p>
                <p><strong>User Email:</strong> {{ $teacher->user->email ?? 'N/A' }}</p>
            </div>

            <div class="mt-4">
                <a href="{{ route('information.seeTeacher') }}" class="text-blue-600 hover:underline">← Back to Teachers</a>
            </div>
        </div>
    </div>
</x-app-layout>
