<x-entrylayout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ 'Add Exam' }}
        </h2>
    </x-slot>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('entries.addExam.store') }}" method="POST" class="space-y-6 max-w-md mx-auto bg-white dark:bg-gray-800 p-6 rounded shadow">
        @csrf

        <div>
            <label class="block mb-1 font-semibold" for="title">Exam Title</label>
            <input type="text" id="title" name="title" value="{{ old('title') }}"
                   placeholder="Enter exam title"
                   class="border rounded px-3 py-2 w-full @error('title') border-red-500 @enderror"/>
            @error('title')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block mb-1 font-semibold" for="exam_date">Exam Date</label>
            <input type="date" id="exam_date" name="exam_date" value="{{ old('exam_date') }}"
                   class="border rounded px-3 py-2 w-full @error('exam_date') border-red-500 @enderror"/>
            @error('exam_date')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block mb-1 font-semibold" for="class_id">Class</label>
            <select id="class_id" name="class_id" class="border rounded px-3 py-2 w-full @error('class_id') border-red-500 @enderror">
                <option value="">Select Class</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" {{ old('class_id') == $class->id ? 'selected' : '' }}>
                        {{ $class->class_name }} {{ $class->section ? '- ' . $class->section : '' }}
                    </option>
                @endforeach
            </select>
            @error('class_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600 transition">
                Save Exam
            </button>
        </div>
    </form>
</x-entrylayout>
