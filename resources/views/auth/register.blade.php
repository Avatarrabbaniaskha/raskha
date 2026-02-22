<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>REGISTER</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>

<div class="page">
    <div class="card">
        <h2>Create Account</h2>
        <p class="subtitle">Register to create your account</p>

        <form>
            <input type="text" placeholder="Full Name">
            <input type="email" placeholder="Email">
            <input type="password" placeholder="Password">

            <button type="submit">Register</button>
        </form>

        <p class="register">
            Already have an account?
            <a href="/login">Sign in</a>
        </p>
    </div>
</div>

</body>
</html>
