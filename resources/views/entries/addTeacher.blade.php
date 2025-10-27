
<x-entrylayout>
     <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ 'Edit Teacher' }}
        </h2>
    </x-slot>
    <div class="max-w-2xl mx-auto py-6">
        
        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('entries.addTeacher') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="user_id" class="block font-medium text-gray-700">User</label>
                <select name="user_id" id="user_id" class="mt-1 block w-full border-gray-300 rounded">
                    <option value="">Select User</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
                @error('user_id') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="employee_number" class="block font-medium text-gray-700">Employee Number</label>
                <input type="text" name="employee_number" id="employee_number" class="mt-1 block w-full border-gray-300 rounded" value="{{ old('employee_number') }}">
                @error('employee_number') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="department" class="block font-medium text-gray-700">Department</label>
                <input type="text" name="department" id="department" class="mt-1 block w-full border-gray-300 rounded" value="{{ old('department') }}">
                @error('department') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="phone" class="block font-medium text-gray-700">Phone</label>
                <input type="text" name="phone" id="phone" class="mt-1 block w-full border-gray-300 rounded" value="{{ old('phone') }}">
                @error('phone') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Add Teacher</button>
            </div>
        </form>
    </div>
</x-entrylayout>