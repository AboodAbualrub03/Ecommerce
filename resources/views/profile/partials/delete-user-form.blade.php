<p class="text-muted">Once your account is deleted, all data will be permanently removed.</p>

<form method="post" action="{{ route('profile.destroy') }}" 
      onsubmit="return confirm('Are you sure you want to delete your account?')">
    @csrf
    @method('delete')

    <div class="mb-3">
        <label class="form-label fw-semibold">Confirm Password</label>
        <input type="password" name="password" class="form-control">
        @error('password', 'userDeletion') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    <button type="submit" class="btn btn-outline-danger px-4">
        <i class="bi bi-trash"></i> Delete Account
    </button>
</form>