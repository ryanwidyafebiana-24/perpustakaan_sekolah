<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;

            background-image: linear-gradient(rgba(0, 0, 0, 0.35),
                rgba(0, 0, 0, 0.35)),
            url("{{ asset('img/image.png') }}");

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .login-card {
            width: 420px;
            padding: 35px;
            border-radius: 20px;

            color: white;

            animation: warnaCard 8s ease infinite;

            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);

            backdrop-filter: blur(10px);
        }

        /* WARNA BIRU DASHBOARD */
        @keyframes warnaCard {

            0% {
                background: rgba(78, 115, 223, 0.45);
            }

            33% {
                background: rgba(54, 185, 204, 0.45);
            }

            66% {
                background: rgba(36, 74, 190, 0.45);
            }

            100% {
                background: rgba(78, 115, 223, 0.45);
            }
        }

        .icon {
            text-align: center;
            font-size: 55px;
            margin-bottom: 10px;
            color: white;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            font-weight: bold;
        }

        .form-control {
            height: 50px;
            border: none;
            border-radius: 12px;
            margin-bottom: 15px;
            background: rgba(255, 255, 255, 0.9);
        }

        .form-control:focus {
            box-shadow: none;
            border: 2px solid #4e73df;
        }

        .btn-login {
            height: 50px;
            border: none;
            border-radius: 12px;
            background: #4e73df;
            color: white;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #2e59d9;
            transform: scale(1.03);
        }

        .register-link {
            text-align: center;
            margin-top: 18px;
        }

        .register-link a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .alert {
            border-radius: 12px;
        }
    </style>
</head>

<body>

    <div class="login-card">

        <div class="icon">
            <i class="fa-solid fa-book-open"></i>
        </div>

        <h2>Login</h2>

        @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
        @endif

        @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <input type="email"
                name="email"
                class="form-control"
                placeholder="Masukkan Email"
                required>

            <input type="password"
                name="password"
                class="form-control"
                placeholder="Masukkan Password"
                required>

            <button type="submit"
                class="btn btn-login w-100">

                <i class="fa-solid fa-right-to-bracket"></i>
                Login

            </button>

        </form>

        <div class="register-link">
            Belum punya akun?
            <a href="{{ route('register') }}">
                Register
            </a>
        </div>

    </div>

</body>

</html>