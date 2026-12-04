<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>
    <h1>Register</h1>
    @include('components.navbar')
    <form action="/register" method="POST">
        @csrf
        <label>Name</label>
        <input type="text" name="name" value="{{ old('name') }}" required>
        @error('name')<p>{{ $message }}</p>@enderror
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>
        @error('email')<p>{{ $message }}</p>@enderror
        <label>Password</label>
        <input type="password" name="password" required>
        @error('password')<p>{{ $message }}</p>@enderror
        <label>Confirm Password</label>
        <input type="password" name="password_confirmation" required>
        <button type="submit">Register</button>
    </form>
</body>
</html>
