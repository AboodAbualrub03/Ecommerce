<x-guest-layout>
    <div class="text-center mb-4">
        <h2 style="color:white; font-weight:700;">Forgot Password? 🔐</h2>
        <p style="color:rgba(255,255,255,0.6); font-size:0.9rem;">
            No problem! Enter your email and we'll send you a reset link.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-4">
            <label class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   class="form-control" required autofocus>
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <button type="submit" class="btn-auth">
            Send Reset Link →
        </button>

        <p class="text-center mt-3 small" style="color:rgba(255,255,255,0.6);">
            Remember your password?
            <a href="{{ route('login') }}" style="color:white; font-weight:600; text-decoration:none;">Login</a>
        </p>
    </form>
</x-guest-layout>