<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="role" :value="__('Daftar Sebagai')" />
            <select id="role" name="role" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm p-2.5" required onchange="togglePasarField()">
                <option value="warga">Warga (Masyarakat Umum)</option>
                <option value="pedagang">Pedagang Pasar</option>
            </select>
            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>

        <div class="mt-4" id="pasar_field" style="display: none;">
            <x-input-label for="pasar" :value="__('Lokasi Tempat Dagang / Pasar')" />
            <select id="pasar" name="pasar" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm p-2.5">
                <option value="">-- Pilih Lokasi Pasar --</option>
                <option value="Pasar Manis">Pasar Manis</option>
                <option value="Pasar Wage">Pasar Wage</option>
            </select>
            <x-input-error :messages="$errors->get('pasar')" class="mt-2" />
        </div>

        <script>
            function togglePasarField() {
                const role = document.getElementById('role').value;
                const pasarField = document.getElementById('pasar_field');
                const pasarSelect = document.getElementById('pasar');

                if (role === 'pedagang') {
                    pasarField.style.display = 'block';
                    pasarSelect.setAttribute('required', 'required');
                } else {
                    pasarField.style.display = 'none';
                    pasarSelect.removeAttribute('required');
                    pasarSelect.value = '';
                }
            }
        </script>
        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
