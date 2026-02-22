<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>LOGIN</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>

<div class="page">
    <div class="card">
        <h2>Sign in</h2>
        <p class="subtitle">Sign in or create an account</p>

        <<form method="POST" action="/login">@csrf

    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>

    <button type="submit">Continue</button>
</form>


        <p class="register">
            Don't have an account? <a href="/register">Register</a>

        </p>
    </div>
</div>

</body>
</html>
