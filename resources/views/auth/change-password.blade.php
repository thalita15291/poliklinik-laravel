<x-layouts.app title="Ganti Password">
    <div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow mt-6">
        <h2 class="text-xl font-bold mb-4">Ganti Password</h2>

        @if(session('success'))
            <div class="alert alert-success mb-4">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST">
            @csrf
            <div class="form-control mb-3">
                <label class="label"><span class="label-text">Password Lama</span></label>
                <input type="password" name="current_password" class="input input-bordered w-full @error('current_password') input-error @enderror" required>
                @error('current_password')
                    <p class="text-error text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-control mb-3">
                <label class="label"><span class="label-text">Password Baru</span></label>
                <input type="password" name="password" class="input input-bordered w-full @error('password') input-error @enderror" required>
                @error('password')
                    <p class="text-error text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-control mb-4">
                <label class="label"><span class="label-text">Konfirmasi Password Baru</span></label>
                <input type="password" name="password_confirmation" class="input input-bordered w-full" required>
            </div>

            <button type="submit" class="btn btn-primary w-full">Simpan Password Baru</button>
        </form>
    </div>
</x-layouts.app>