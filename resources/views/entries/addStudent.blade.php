{{-- @extends('components.entrylayout')

This didnt work, mullaaa
@section('page-content')
    <form method="POST">
        @csrf
        <div class="space-y-4">
            <input type="text" name="name" placeholder="Student Name" class="input"/>
            <input type="email" name="email" placeholder="Email" class="input"/>
            <button type="submit" class="btn btn-blue">Save Student</button>
        </div>
    </form>
@endsection --}}
<x-entrylayout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ 'Edit Student' }}
        </h2>
    </x-slot>
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif
    <form action="{{ route('entries.addStudent') }}" method="POST" class="space-y-6 max-w-3xl mx-auto bg-white dark:bg-gray-800 p-6 rounded shadow">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Student Number -->
            <div>
                <label class="block mb-1 font-semibold" for="student_number">Student Number</label>
                <input type="text" id="student_number" name="student_number" value="{{ old('student_number') }}"
                       placeholder="Enter student number"
                       class="border rounded px-3 py-2 w-full @error('student_number') border-red-500 @enderror"/>
                @error('student_number')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Gender -->
            <div>
                <label class="block mb-1 font-semibold" for="gender">Gender</label>
                <select id="gender" name="gender" class="border rounded px-3 py-2 w-full @error('gender') border-red-500 @enderror">
                    <option value="">Select Gender</option>
                    <option value="male" {{ old('gender')=='male' ? 'selected' : '' }}>Male</option>
                    <option value="female" {{ old('gender')=='female' ? 'selected' : '' }}>Female</option>
                </select>
                @error('gender')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Date of Birth -->
            <div>
                <label class="block mb-1 font-semibold" for="date_of_birth">Date of Birth</label>
                <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth') }}"
                       class="border rounded px-3 py-2 w-full @error('date_of_birth') border-red-500 @enderror"/>
                @error('date_of_birth')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Phone Number -->
            <div>
                <label class="block mb-1 font-semibold" for="phone_number">Phone Number</label>
                <input type="text" id="phone_number" name="phone_number" value="{{ old('phone_number') }}"
                       placeholder="Enter phone number"
                       class="border rounded px-3 py-2 w-full @error('phone_number') border-red-500 @enderror"/>
                @error('phone_number')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Address (full width) -->
        <div>
            <label class="block mb-1 font-semibold" for="address">Address</label>
            <input type="text" id="address" name="address" value="{{ old('address') }}"
                   placeholder="Enter address"
                   class="border rounded px-3 py-2 w-full @error('address') border-red-500 @enderror"/>
            @error('address')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600 transition">
                Save Student
            </button>
        </div>
    </form>
</x-entrylayout>
