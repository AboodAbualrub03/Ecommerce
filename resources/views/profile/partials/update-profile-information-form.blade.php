<form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data">
    @csrf
    @method('patch')

    {{-- Avatar --}}
    <div class="mb-4 text-center">
        <img src="{{ Auth::user()->avatar ? asset(Auth::user()->avatar) : asset('assets/img/logo.svg') }}"
            class="rounded-circle mb-3" style="width:100px; height:100px; object-fit:cover; border: 3px solid #e63946;">
        <div>
            <label class="form-label fw-semibold d-block">Profile Picture</label>
            <input type="file" name="avatar" class="form-control" accept="image/*">
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">Name</label>
        <input type="text" name="name" class="form-control" value="{{ Auth::user()->name }}" required>
        @error('name')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">Email</label>
        <input type="email" name="email" class="form-control" value="{{ Auth::user()->email }}" required>
        @error('email')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-danger px-4">
        <i class="bi bi-save"></i> Save
    </button>

    @if (session('status') === 'profile-updated')
        <span class="text-success ms-2"><i class="bi bi-check-circle"></i> Saved!</span>
    @endif
</form>
