<x-informationlayout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Book Details') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 space-y-4">

                <h1 class="text-2xl font-bold mb-2">{{ $book->book_title }}</h1>
                <p><strong>Author:</strong> {{ $book->author }}</p>
                <p><strong>Availability:</strong> {{ $book->available ? 'Available' : 'Checked Out' }}</p>
                <p><strong>Created At:</strong> {{ $book->created_at->format('Y-m-d') }}</p>
                <p><strong>Updated At:</strong> {{ $book->updated_at->format('Y-m-d') }}</p>

                <div class="mt-4">
                    <a href="{{ route('information.seeBooks') }}" class="text-blue-600 hover:underline">← Back to Library</a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
