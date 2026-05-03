<x-guest-layout>
    <div class="auth-card-head">
        <div>
            <h1>Daftar Akun Pegawai</h1>
            <p>Akun yang dibuat dari halaman ini akan menjadi role pegawai.</p>
        </div>
        <a class="auth-link" href="{{ route('login') }}">Login</a>
    </div>

    <div class="auth-card-body">
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div style="margin-bottom: 12px;">
                <label for="name">Nama</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
                @error('name') <div class="auth-error">{{ $message }}</div> @enderror
            </div>

            <div style="margin-bottom: 12px;">
                <label for="username">Username</label>
                <input id="username" type="text" name="username" value="{{ old('username') }}" required autocomplete="username">
                @error('username') <div class="auth-error">{{ $message }}</div> @enderror
            </div>

            <div style="margin-bottom: 12px;">
                <label for="email">Email (opsional)</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email">
                @error('email') <div class="auth-error">{{ $message }}</div> @enderror
            </div>

            <div style="margin-bottom: 12px;">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required autocomplete="new-password">
                @error('password') <div class="auth-error">{{ $message }}</div> @enderror
            </div>

            <div style="margin-bottom: 12px;">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
                @error('password_confirmation') <div class="auth-error">{{ $message }}</div> @enderror
            </div>

            <div style="margin-top: 16px;">
                <button class="auth-btn" type="submit">Register</button>
            </div>
        </form>
    </div>
</x-guest-layout>
