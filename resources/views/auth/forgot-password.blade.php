<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-6">
    <button type="submit" style="background: linear-gradient(to right, #06b6d4, #2563eb) !important; color: white !important; padding: 12px 25px; border-radius: 12px; border: none; font-weight: bold; cursor: pointer; font-size: 14px; box-shadow: 0 4px 15px rgba(6, 182, 212, 0.3); transition: all 0.2s;" onmouseover="this.style.opacity='0.9'; this.style.transform='translateY(-1px)'" onmouseout="this.style.opacity='1'; this.style.transform='translateY(0)'">
        {{ __('Email Password Reset Link') }}
    </button>
</div>
    </form>
</x-guest-layout>
