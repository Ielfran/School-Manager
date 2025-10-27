<nav x-data="{ open: false }" class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('entries.addStudent')" :active="request()->routeIs('entries.addStudent')">
                        {{ __('Edit Student') }}
                    </x-nav-link>
                </div>
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('entries.addTeacher')" :active="request()->routeIs('entries.addTeacher')">
                        {{ __('Edit Teacher') }}
                    </x-nav-link>
                </div>
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('entries.addSubject')" :active="request()->routeIs('entries.addSubject')">
                        {{ __('Edit Subject') }}
                    </x-nav-link>
                </div>
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('entries.addClass')" :active="request()->routeIs('entries.addClass')">
                        {{ __('Edit Class') }}
                    </x-nav-link>
                </div>
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('entries.addClassroom')" :active="request()->routeIs('entries.addClassroom')">
                        {{ __('Edit Classroom') }}
                    </x-nav-link>
                </div>
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('entries.addBooks')" :active="request()->routeIs('entries.addBooks')">
                        {{ __('Edit Books') }}
                    </x-nav-link>
                </div>
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('entries.addExam')" :active="request()->routeIs('entries.addExam')">
                        {{ __('Edit Exam') }}
                    </x-nav-link>
                </div>
            </div>
        </div>
    </div>
</nav>
