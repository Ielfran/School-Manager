<x-app-layout> 
    <x-slot name="header">
         <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $header ?? 'Available Information' }}
         </h2>
    </x-slot>
    <hr>
@include('components.informationnavigation')


 <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        {{ $slot }}
    </div>
</x-app-layout>