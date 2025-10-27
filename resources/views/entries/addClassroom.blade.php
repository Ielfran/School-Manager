<x-entrylayout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ 'Add Classroom' }}
        </h2>
    </x-slot>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('entries.addClassroom.store') }}" method="POST" class="space-y-6 max-w-md mx-auto bg-white dark:bg-gray-800 p-6 rounded shadow">
        @csrf

        <div>
            <label class="block mb-1 font-semibold" for="name">Classroom Name</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}"
                   placeholder="Enter classroom name (e.g., Grade 10 - Section A)"
                   class="border rounded px-3 py-2 w-full @error('name') border-red-500 @enderror"/>
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block mb-1 font-semibold" for="teacher_id">Assign Teacher (Optional)</label>
            <select id="teacher_id" name="teacher_id"
                    class="border rounded px-3 py-2 w-full @error('teacher_id') border-red-500 @enderror">
                <option value="">Select Teacher</option>
                @foreach($teachers as $teacher)
                    <option value="{{ $teacher->id }}" {{ old('teacher_id') == $teacher->id ? 'selected' : '' }}>
                        {{ $teacher->employee_number }} - {{ $teacher->user->name ?? '' }}
                    </option>
                @endforeach
            </select>
            @error('teacher_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600 transition">
                Save Classroom
            </button>
        </div>
    </form>
</x-entrylayout>
