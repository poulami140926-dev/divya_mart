<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login | DivyaMart</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="{{ asset('css/login.css') }}">


</head>
<body>
<section class="login-page">

    <div class="login-overlay"></div>

    <div class="login-card">

        <div class="login-logo">
            <a href="{{ route('home') }}"><img src="{{ asset('img/logo1.png') }}" alt="DivyaMart" class="w-100"></a>
        </div>

        <h3>Login to Your Account</h3>
        <p class="login-subtitle">
            Access your account and explore amazing products.
        </p>

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <div class="login-input">
                <i class="bi bi-envelope"></i>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="Email Address" autocomplete="email" required autofocus>
            </div>

            <div class="login-input">
                <i class="bi bi-lock"></i>
                <input type="password" name="password" placeholder="Password" autocomplete="current-password" required>
            </div>

            <div class="login-options">
                <label>
                    <input type="checkbox" name="remember" value="1"> Remember me
                </label>
            </div>

            <button type="submit" class="login-btn">
                LOGIN <i class="bi bi-arrow-right"></i>
            </button>
        </form>

        <div class="login-bottom">
            Don't have an account?
            <a href="{{ route('register') }}">Create Account</a>
        </div>

    </div>

</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="{{ asset('js/script.js') }}"></script>

</body>
</html>