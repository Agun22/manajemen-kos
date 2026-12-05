<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-6 text-center">
        <h3 class="font-bold text-xl text-gray-800">Masuk ke SIM KOS</h3>
        <p class="text-xs text-gray-500 mt-1">Sistem Manajemen Kos Terpadu</p>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full text-sm" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full text-sm"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">Ingat Saya</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button class="w-full justify-center py-2.5">
                Masuk
            </x-primary-button>
        </div>
    </form>

    <!-- Kotak Kredensial Demo -->
    <div class="mt-6 pt-5 border-t border-gray-100 text-xs text-gray-600 space-y-2 bg-gray-50 p-4 rounded-xl">
        <p class="font-bold text-gray-800">Akun Demo Siap Pakai (Password: <code>password</code>):</p>
        <div class="flex items-center justify-between">
            <span>👑 <strong>Admin (Pemilik):</strong></span>
            <code class="bg-white px-2 py-0.5 rounded border text-indigo-600 font-bold">admin@kos.com</code>
        </div>
        <div class="flex items-center justify-between">
            <span>👤 <strong>Penghuni (Budi):</strong></span>
            <code class="bg-white px-2 py-0.5 rounded border text-emerald-600 font-bold">budi@example.com</code>
        </div>
        <div class="flex items-center justify-between">
            <span>👤 <strong>Penghuni (Siti):</strong></span>
            <code class="bg-white px-2 py-0.5 rounded border text-emerald-600 font-bold">siti@example.com</code>
        </div>
    </div>
</x-guest-layout>
