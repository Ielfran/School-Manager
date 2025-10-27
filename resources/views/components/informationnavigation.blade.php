<nav x-data="{ open: false }" class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('information.seeStudent')" :active="request()->routeIs('information.seeStudent')">
                        {{ __('Student Information') }}
                    </x-nav-link>
                </div>
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('information.seeTeacher')" :active="request()->routeIs('information.seeTeacher')">
                        {{ __('Teacher Information') }}
                    </x-nav-link>
                </div>
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('information.seeSubject')" :active="request()->routeIs('information.seeSubject')">
                        {{ __('Subject Information') }}
                    </x-nav-link>
                </div>
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('information.seeClass')" :active="request()->routeIs('information.seeClass')">
                        {{ __('Class Information') }}
                    </x-nav-link>
                </div>
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('information.seeClassroom')" :active="request()->routeIs('information.seeClassroom')">
                        {{ __('Classroom Information') }}
                    </x-nav-link>
                </div>
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('information.seeBooks')" :active="request()->routeIs('information.seeBooks')">
                        {{ __('Library Information') }}
                    </x-nav-link>
                </div>
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('information.seeExam')" :active="request()->routeIs('information.seeExam')">
                        {{ __('Exam Information') }}
                    </x-nav-link>
                </div>
            </div>
        </div>
    </div>
</nav>
