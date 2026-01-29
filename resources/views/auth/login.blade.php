<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <x-input-label for="login_identitas" :value="__('Email Petugas / NISN Siswa')" />
            <x-text-input id="login_identitas" class="block mt-1 w-full" 
                          type="text" 
                          name="login_identitas" 
                          :value="old('login_identitas')" 
                          placeholder="Masukkan Email atau NISN Anda"
                          required autofocus />
            <x-input-error :messages="$errors->get('login_identitas')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Kata Sandi')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            placeholder="Masukkan Kata Sandi"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Ingat saya di perangkat ini') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Lupa kata sandi?') }}
                </a>
            @endif

            <x-primary-button class="ms-3" style="background-color: #4f46e5 !important; font-weight: bold;">
                {{ __('MASUK SEKARANG') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>