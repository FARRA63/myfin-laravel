<x-guest-layout>
    <div class="auth-box">
        <div class="brand">MyFin💰</div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <label>Name</label>
            <input type="text" name="name" placeholder="Enter name" required>
            @error('name') <small>{{ $message }}</small> @enderror

            <label>Email</label>
            <input type="email" name="email" placeholder="Enter email" required>
            @error('email') <small>{{ $message }}</small> @enderror

            <label>Password</label>
            <input type="password" name="password" placeholder="Enter password" required>
            @error('password') <small>{{ $message }}</small> @enderror

            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" required>

            <button type="submit">Register</button>

            <div class="link">
                Already have an acc? <a href="{{ route('login') }}">Login</a>
            </div>
        </form>
    </div>
</x-guest-layout>
