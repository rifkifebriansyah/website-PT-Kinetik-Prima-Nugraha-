<x-guest-layout>
    <!-- Session Status -->
    <div class="auth-card-head">
        <div>
            <h1>Masuk</h1>
            <p>Gunakan username dan password Anda.</p>
        </div>
        <a class="auth-link" href="{{ route('register') }}">Daftar</a>
    </div>

    <div class="auth-card-body">
        @if (session('status'))
            <div class="auth-success">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div style="margin-bottom: 12px;">
                <label for="username">Username</label>
                <input id="username" type="text" name="username" value="{{ old('username') }}" required autofocus autocomplete="username" placeholder="Masukan Username">
                @error('username') <div class="auth-error">{{ $message }}</div> @enderror
            </div>

            <div style="margin-bottom: 12px;">
                <label for="role">Login Sebagai</label>
                <select id="role" name="role" required>
                    <option value="">-- Pilih Role --</option>
                    <option value="pegawai" @selected(old('role') === 'pegawai')>Pegawai</option>
                    <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                </select>
                @error('role') <div class="auth-error">{{ $message }}</div> @enderror
            </div>

            <div style="margin-bottom: 12px;">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Masukan Password">
                @error('password') <div class="auth-error">{{ $message }}</div> @enderror
            </div>

            <div class="auth-row">
                <label style="display:flex;align-items:center;gap:8px;">
                    <input id="remember_me" type="checkbox" name="remember" style="width:auto;">
                    <span>Ingat saya</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="auth-link" href="{{ route('password.request') }}">Lupa password?</a>
                @endif
            </div>

            <div style="margin-top: 16px;">
                <button class="auth-btn" type="submit">Login</button>
            </div>
        </form>
    </div>
</x-guest-layout>
