<x-guest-layout>
    <div class="text-center mb-4">
        <h2 style="color:white; font-weight:700;">Welcome Back 👋</h2>
        <p style="color:rgba(255,255,255,0.6);">Login to your TechStore account</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   class="form-control" required autofocus>
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input id="password" type="password" name="password"
                   class="form-control" required>
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <label class="d-flex align-items-center gap-2" style="color:rgba(255,255,255,0.7);">
                <input type="checkbox" name="remember"> Remember me
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="forgot-link">
                    Forgot password?
                </a>
            @endif
        </div>

        <button type="submit" class="btn-auth">
            Login →
        </button>

        <p class="text-center mt-3 small" style="color:rgba(255,255,255,0.6);">
            Don't have an account?
            <a href="{{ route('register') }}" style="color:white; font-weight:600; text-decoration:none;">Register</a>
        </p>
    </form>
</x-guest-layout>