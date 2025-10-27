<x-entrylayout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ 'Add Book' }}
        </h2>
    </x-slot>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('entries.addBooks.store') }}" method="POST" class="space-y-6 max-w-md mx-auto bg-white dark:bg-gray-800 p-6 rounded shadow">
        @csrf

        <div>
            <label class="block mb-1 font-semibold" for="book_title">Book Title</label>
            <input type="text" id="book_title" name="book_title" value="{{ old('book_title') }}"
                   placeholder="Enter book title"
                   class="border rounded px-3 py-2 w-full @error('book_title') border-red-500 @enderror"/>
            @error('book_title')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block mb-1 font-semibold" for="author">Author</label>
            <input type="text" id="author" name="author" value="{{ old('author') }}"
                   placeholder="Enter author name"
                   class="border rounded px-3 py-2 w-full @error('author') border-red-500 @enderror"/>
            @error('author')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center">
            <input type="checkbox" id="available" name="available" value="1" {{ old('available', 1) ? 'checked' : '' }}
                   class="mr-2">
            <label for="available" class="font-semibold">Available</label>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600 transition">
                Save Book
            </button>
        </div>
    </form>
</x-entrylayout>
