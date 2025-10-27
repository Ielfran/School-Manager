<x-app-layout> 
    <x-slot name="header">
         <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $header ?? 'Available Entries' }}
         </h2>
    </x-slot>
    <hr>
@include('components.entries_navigation')
{{-- 
@section('content')
    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        @yield('page-content')
    </div>
@endsection --}}

 <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        {{ $slot }}
    </div>
</x-app-layout>