<x-guest-layout>
    <div class="auth-box">
        <div class="brand">MyFin💰</div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <label>Email</label>
            <input type="email" name="email" placeholder="Masukkan email" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password" required>

            <!-- <a href="{{ route('password.request') }}" class="forgot">
                Forgot password?
            </a> -->

            <button type="submit">Login</button>

            <div class="link">
                Don't have an acc yeet? <a href="{{ route('register') }}">Register</a>
            </div>
        </form>
    </div>
</x-guest-layout>
