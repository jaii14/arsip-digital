<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verifikasi - Arsip Digital</title>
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

        .verify-box {
            position: relative;
            background: rgba(255, 255, 255, 0.15);
            padding: 40px 30px;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.4);
            width: 360px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            text-align: center;
            color: #fff;
        }

        .verify-box h3 {
            margin-bottom: 25px;
            font-weight: 700;
            font-size: 1.6em;
        }

        .otp-inputs {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .otp-inputs input {
            width: 45px;
            height: 55px;
            font-size: 24px;
            text-align: center;
            border-radius: 10px;
            border: 2px solid #ccc;
            background: rgba(255, 255, 255, 0.9);
            transition: 0.2s ease;
        }

        .otp-inputs input:focus {
            border-color: #0d47a1;
            box-shadow: 0 0 8px rgba(13, 71, 161, 0.5);
            transform: scale(1.1);
        }

        button {
            width: 100%;
            padding: 12px;
            background: #0d47a1;
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            font-size: 1em;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button:hover {
            background: #08306b;
        }

        .alert {
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-size: 0.9em;
            animation: fadeIn 0.4s ease;
        }

        .alert-success {
            background-color: rgba(76, 175, 80, 0.2);
            border: 1px solid rgba(76, 175, 80, 0.8);
            color: #d4edda;
        }

        .alert-danger {
            background-color: rgba(244, 67, 54, 0.2);
            border: 1px solid rgba(244, 67, 54, 0.8);
            color: #f8d7da;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .timer {
            position: absolute;
            top: 20px;
            right: 20px;
            font-weight: bold;
            color: #fff;
            background: rgba(0, 0, 0, 0.3);
            padding: 6px 12px;
            border-radius: 8px;
        }

        .resend-btn {
            display: none;
            margin-top: 15px;
            padding: 10px;
            background: #ff9800;
            border: none;
            border-radius: 6px;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .resend-btn:hover {
            background: #e68900;
        }

        @media (max-width: 480px) {
            .verify-box {
                width: 90%;
                padding: 30px 20px;
            }

            .otp-inputs input {
                width: 40px;
                height: 50px;
                font-size: 20px;
            }

            .timer {
                top: 10px;
                right: 10px;
            }
        }
    </style>
</head>
<body>

<div class="verify-box">
    <div class="timer" id="timer">01:00</div>
    <h3>Masukkan Kode OTP</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

        <form action="/verify" method="POST" id="otpForm">
        @csrf
        <div class="otp-inputs">
            @for ($i = 0; $i < 6; $i++)
                <input type="text" name="otp[]" maxlength="1" inputmode="numeric" pattern="[0-9]*" required>
            @endfor
        </div>
        <button type="submit">Verifikasi</button>
    </form>

    <a href="{{ route('login') }}" class="resend-btn" id="resendBtn">Kembali ke Login</a>
</div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const inputs = document.querySelectorAll('.otp-inputs input');
        const form = document.getElementById('otpForm');
        const timerElement = document.getElementById('timer');
        const resendBtn = document.getElementById('resendBtn');

        // Fokus otomatis antar kotak input
        inputs.forEach((input, index) => {
            input.addEventListener('input', () => {
                if (input.value.length === 1 && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
            });

            input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && !input.value && index > 0) {
                    inputs[index - 1].focus();
                }
            });
        });

        // Gabungkan input saat submit
        form.addEventListener('submit', function () {
            const otp = Array.from(inputs).map(i => i.value).join('');
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'otp';
            hiddenInput.value = otp;
            form.appendChild(hiddenInput);
        });

        // Timer 1 menit countdown
        let seconds = 60;
        const interval = setInterval(() => {
            seconds--;
            const mins = String(Math.floor(seconds / 60)).padStart(2, '0');
            const secs = String(seconds % 60).padStart(2, '0');
            timerElement.textContent = `${mins}:${secs}`;

            if (seconds <= 0) {
                clearInterval(interval);
                timerElement.textContent = "00:00";
                resendBtn.style.display = 'inline-block';
            }
        }, 1000);
    });
</script>
</body>
</html>
