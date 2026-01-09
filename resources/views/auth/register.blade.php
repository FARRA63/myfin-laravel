<x-guest-layout>
    <div class="auth-box">
        <div class="brand">MyFin💰</div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <label>Email</label>
            <input type="email" name="email" placeholder="Enter email" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Enter password" required>

            <label>Confirm Password</label>
            <input type="password" name="password_confirmation"
                   placeholder="Re-Enter password" required>

            <button type="submit">Register</button>

            <div class="link">
                Already have an acc? <a href="{{ route('login') }}">Login</a>
            </div>
        </form>
    </div>
</x-guest-layout>
