<x-guest-layout>
    <div class="text-center mb-4">
        <h1 class="text-xl font-bold text-gray-700 uppercase tracking-widest">
            Universidad Politécnica de Texcoco
        </h1>
        <p class="text-gray-500 text-xs font-semibold">Sistema Web - Práctica 13</p>
    </div>

    <div class="mb-6 text-center">
        <x-application-logo />
    </div>

    <div class="bg-white p-10 rounded-xl shadow-2xl border border-gray-100">
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-6">
                <x-text-input id="email" class="block mt-1 w-full border-0 border-b-2 border-cyan-500 focus:ring-0 focus:border-cyan-600 shadow-none placeholder-gray-400" 
                    type="email" name="email" :value="old('email')" required autofocus placeholder="Correo electrónico" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="mt-8 mb-4">
                <x-text-input id="password" class="block mt-1 w-full border-0 border-b-2 border-cyan-500 focus:ring-0 focus:border-cyan-600 shadow-none placeholder-gray-400" 
                    type="password" name="password" required autocomplete="current-password" placeholder="Contraseña" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="flex flex-col mt-8">
                @if (Route::has('password.request'))
                    <a class="text-sm text-[#00a19a] hover:text-cyan-800 mb-6 text-left" href="{{ route('password.request') }}">
                        {{ __('Restablecer contraseña') }}
                    </a>
                @endif

                <x-primary-button class="w-full justify-center bg-[#00a19a] hover:bg-[#008a84] active:bg-[#007a75] py-3 rounded-full text-lg normal-case tracking-normal shadow-md">
                    {{ __('Iniciar Sesión') }}
                </x-primary-button>
            </div>
        </form>
    </div>
</x-guest-layout>