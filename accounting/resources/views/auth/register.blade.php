<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>ثبت نام</title>
</head>
<body>
<h2>فرم ثبت نام</h2>
@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif
<form method="POST" action="{{ route('register.post') }}">
    @csrf
    <label>ایمیل:</label>
    <input type="email" name="email" required>
    <label>رمز:</label>
    <input type="password" name="password" required>
    <button type="submit">ثبت نام</button>
</form>
<a href="{{ route('login') }}">ورود</a>
</body>
</html>
