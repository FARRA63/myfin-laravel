<!-- <x-guest-layout>
    <div class="auth-box">
        <div class="brand">MyFin💰</div>

        <div class="desc">
            Enter your email to receive a password reset link
        </div>

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <label>Email</label>
            <input type="email" name="email" placeholder="Enter email" required>

            <button type="submit">Send reset link email</button>

            <div class="link">
                <a href="{{ route('login') }}">Back to Login</a>
            </div>
        </form>
    </div>
</x-guest-layout> -->
