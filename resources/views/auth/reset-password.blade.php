<x-guest-layout>
    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4 relative"> <!-- Changed: added relative -->
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full pr-10"
                          type="password"
                          name="password"
                          required autocomplete="new-password" />

            <button type="button" id="togglePassword" class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-500"> <!-- New -->
                Show
            </button>

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4 relative"> <!-- Changed: added relative -->
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full pr-10"
                          type="password"
                          name="password_confirmation" required autocomplete="new-password" />

            <button type="button" id="togglePasswordConfirmation" class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-500"> <!-- New -->
                Show
            </button> <!-- New -->

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Reset Password') }}
            </x-primary-button>
        </div>
    </form>

    <!-- Show/Hide Password Script --> <!-- New -->
    <script> <!-- New -->
        const password = document.getElementById('password'); <!-- New -->
        const toggle = document.getElementById('togglePassword'); <!-- New -->

        toggle.addEventListener('click', () => { <!-- New -->
            if (password.type === 'password') { <!-- New -->
                password.type = 'text'; <!-- New -->
                toggle.textContent = 'Hide'; <!-- New -->
            } else { <!-- New -->
                password.type = 'password'; <!-- New -->
                toggle.textContent = 'Show'; <!-- New -->
            } <!-- New -->
        }); <!-- New -->

        const passwordConfirmation = document.getElementById('password_confirmation'); <!-- New -->
        const toggleConfirm = document.getElementById('togglePasswordConfirmation'); <!-- New -->

        toggleConfirm.addEventListener('click', () => { <!-- New -->
            if (passwordConfirmation.type === 'password') { <!-- New -->
                passwordConfirmation.type = 'text'; <!-- New -->
                toggleConfirm.textContent = 'Hide'; <!-- New -->
            } else { <!-- New -->
                passwordConfirmation.type = 'password'; <!-- New -->
                toggleConfirm.textContent = 'Show'; <!-- New -->
            } <!-- New -->
        }); <!-- New -->
    </script> <!-- New -->
</x-guest-layout>
