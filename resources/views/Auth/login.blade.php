<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Arsip Digital</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Orbitron', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background: url('{{ asset('images/bg-login.png') }}') no-repeat center center/cover;
        }

        .login-box {
            background: rgba(255, 255, 255, 0.2);
            padding: 40px 30px;
            border-radius: 15px;
            backdrop-filter: blur(12px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
            width: 360px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff;
        }

        .login-box h3 {
            margin-bottom: 20px;
            font-weight: 700;
            color: #ffffff;
            font-size: 1.8em;
        }

        .login-box input {
            width: 100%;
            margin: 10px 0;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 1em;
            background: rgba(255, 255, 255, 0.9);
        }

        .login-box input:focus {
            border-color: #0d47a1;
            outline: none;
        }

        .login-box button {
            width: 100%;
            padding: 12px;
            background: #0d47a1;
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease;
            margin-top: 10px;
            font-size: 1em;
        }

        .login-box button:hover {
            background: #08306b;
        }

        .alert-error {
            background-color: rgba(255, 0, 0, 0.2);
            border: 1px solid rgba(255, 0, 0, 0.6);
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            color: #ffdddd;
            font-weight: bold;
            font-size: 0.9em;
            animation: fadeIn 0.3s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 480px) {
            .login-box {
                width: 90%;
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>

    <form action="/login" method="POST" class="login-box">
        <h3>Login Arsip Digital</h3>

        @csrf

        @if(session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif

        <div class="mb-3">
            <input type="email" name="email" placeholder="Email" required>
        </div>

        <div class="mb-3">
            <input type="password" name="password" placeholder="Password" required>
        </div>

        <button type="submit">Kirim OTP</button>
    </form>

</body>
</html>
