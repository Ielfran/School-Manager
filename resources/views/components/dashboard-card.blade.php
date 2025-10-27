@props(['icon', 'color' => 'blue', 'label' => 'Action', 'route' => '#'])

@php
    // Check if current URL matches the route
    $isActive = request()->url() === $route;
@endphp

<a href="{{ $route }}"
   class="flex flex-col items-center p-6 border rounded-2xl transform transition-all duration-200
          {{ $isActive ? 'border-' . $color . '-500 shadow-lg scale-105' : 'border-gray-200 dark:border-gray-700 hover:shadow-lg hover:scale-105' }}
          bg-white dark:bg-gray-800">

    <!-- Icon -->
    <svg class="h-10 w-10 text-{{ $color }}-500 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        {!! $icon !!}
    </svg>

    <!-- Label -->
    <span class="text-sm font-semibold text-gray-800 dark:text-gray-100">
        {{ $label }}
    </span>
</a>
