<x-guest-layout>
    <div class="text-center mb-4">
        <h2 style="color:white; font-weight:700;">Create Account</h2>
        <p style="color:rgba(255,255,255,0.6);">Join TechStore today</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}"
                   class="form-control" required autofocus>
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   class="form-control" required>
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input id="password" type="password" name="password"
                   class="form-control" required>
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <div class="mb-4">
            <label class="form-label">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation"
                   class="form-control" required>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
        </div>

        <button type="submit" class="btn-auth">
            Register →
        </button>

        <p class="text-center mt-3 small" style="color:rgba(255,255,255,0.6);">
            Already have an account?
            <a href="{{ route('login') }}" style="color:white; font-weight:600; text-decoration:none;">Login</a>
        </p>
    </form>
</x-guest-layout>