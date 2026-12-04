<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <h1>Login</h1>
    @include('components.navbar')
    <form action="/login" method="POST">
        @csrf
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>
        <label>Password</label>
        <input type="password" name="password" required>
        @error('email')
            <p>{{ $message }}</p>
        @enderror
        <button type="submit">Login</button>
    </form>
</body>
</html>
