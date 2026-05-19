<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMSync | Registration</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: radial-gradient(circle at top, #0f172a, #020617 75%);
            overflow: hidden;
            color: #fff;
        }

        body::after {
            content: "";
            position: absolute;
            width: 100%;
            height: 100%;
            background-image: linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
            background-size: 40px 40px;
            opacity: 0.3;
        }

        body::before {
            content: "";
            position: absolute;
            width: 800px;
            height: 800px;
            background: radial-gradient(circle, rgba(0, 70, 150, 0.22), transparent 65%);
            top: -200px;
            left: -200px;
            filter: blur(100px);
        }

        .card {
            width: 440px;
            padding: 42px;
            border-radius: 14px;
            background: rgba(2, 6, 20, 0.41);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.06);
            box-shadow: 0 0 60px rgba(15, 24, 199, 0.23);
            position: relative;
            z-index: 2;
        }

        h2 {
            text-align: center;
            font-size: 28px;
            letter-spacing: 2px;
            color: #ffffff;
            margin-bottom: 6px;
        }

        p {
            text-align: center;
            font-size: 12px;
            color: #94a3b8;
            margin-bottom: 28px;
            letter-spacing: 1px;
        }

        .input-box {
            position: relative;
            margin-bottom: 20px;
        }

        input {
            width: 100%;
            padding: 16px 42px 10px 12px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            background: rgba(15, 23, 42, 0.7);
            color: #fff;
            font-size: 14px;
            outline: none;
            transition: 0.25s ease;
        }

        .input-box label {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 13px;
            color: #94a3b8;
            pointer-events: none;
            transition: 0.25s ease;
        }

        .input-box input:focus+label,
        .input-box input:not(:placeholder-shown)+label {
            top: -8px;
            left: 10px;
            font-size: 11px;
            color: #ffffff;
            background: none;
            padding: 0;
            border-radius: 0;
        }

        input:focus {
            border-color: #004a99;
            box-shadow: 0 0 12px rgba(0, 70, 150, 0.35);
        }

        .eye {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #94a3b8;
        }

        .eye:hover {
            color: #fff;
        }

        button {
            width: 100%;
            padding: 14px;
            border-radius: 10px;
            border: 1px solid rgba(0, 70, 150, 0.4);
            background: linear-gradient(90deg, #0f172a, #020617);
            color: #fff;
            font-weight: 600;
            letter-spacing: 1px;
            cursor: pointer;
            transition: 0.25s ease;
        }

        button:hover {
            border-color: #077fff;
            box-shadow: 0 0 15px rgba(0, 70, 150, 0.35);
            transform: translateY(-2px);
            background: linear-gradient(90deg, #203461, #030b2e);
        }

        .forgot {
            margin-top: 14px;
            text-align: center;
            font-size: 12px;
        }

        .forgot a {
            color: #94a3b8;
            text-decoration: none;
        }

        .forgot a:hover {
            color: #fff;
        }

        .login {
            margin-top: 16px;
            text-align: center;
            font-size: 12px;
            color: #94a3b8;
        }

        .login a {
            color: #ffffff;
            text-decoration: none;
            font-weight: 600;
        }

        .login a:hover {
            color: #7c3aed;
        }

        .notif-popup {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            width: 360px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .toast {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px;
            border-radius: 14px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
            transition: 0.3s;
        }

        .toast:hover {
            transform: translateY(-2px);
        }

        .icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 18px;
            background: rgba(255, 255, 255, 0.08);
        }

        .content {
            flex: 1;
            font-size: 13px;
            color: white;
            line-height: 1.4;
        }

        /* ERROR (RED) */
        .error {
            background: rgba(127, 29, 29, 0.9);
            border-left: 4px solid #ef4444;
        }

        .error .icon {
            color: #ffb4b4;
        }

        /* SUCCESS (GREEN) */
        .success {
            background: rgba(20, 83, 45, 0.9);
            border-left: 4px solid #22c55e;
        }

        .success .icon {
            color: #b6ffb6;
        }

        .toast span {
            cursor: pointer;
            font-size: 18px;
            opacity: 0.7;
        }

        .toast span:hover {
            opacity: 1;
        }

        /* Animation */
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translate(-50%, -10px);
            }

            to {
                opacity: 1;
                transform: translate(-50%, 0);
            }
        }
    </style>

</head>

<body>

    <div class="notif-popup">

        @if ($errors->any())
            @foreach ($errors->all() as $error)
                <div class="toast error">
                    <div class="icon">⚠</div>
                    <div class="content">{{ $error }}</div>
                    <span onclick="this.parentElement.remove();">&times;</span>
                </div>
            @endforeach
        @endif

        @if (session('success'))
            <div class="toast success">
                <div class="icon">✓</div>
                <div class="content">{{ session('success') }}</div>
                <span onclick="this.parentElement.remove();">&times;</span>
            </div>
        @endif

    </div>

    <form action="{{ route('signup.store') }}" method="POST">
        @csrf

        <div class="card">

            <h2>SIGN UP</h2>
            <p>School Management System</p>

            <div class="input-box">
                <input type="text" name="name" placeholder=" " required>
                <label>Username</label>
            </div>

            <div class="input-box">
                <input type="email" name="email" placeholder=" " required>
                <label>Email</label>
            </div>

            <div class="input-box">
                <input type="password" name="password" id="password" placeholder=" " required>
                <label>Password</label>
                <span class="eye" onclick="togglePassword()">👁</span>
            </div>

            <div class="input-box">
                <input type="password" name="password_confirmation" id="confirmPassword" placeholder=" " required>
                <label>Confirm Password</label>
                <span class="eye" onclick="togglePassword()">👁</span>
            </div>

            <button type="submit">SIGN UP</button>

            <div class="login">
                Already have an account? <a href="{{ route('login') }}">Login Now!</a>
            </div>

        </div>
    </form>
    <script>
        function togglePassword() {
            const password = document.getElementById("password");
            const confirmPassword = document.getElementById("confirmPassword");
            password.type = password.type === "password" ? "text" : "password";
            confirmPassword.type = confirmPassword.type === "password" ? "text" : "password";
        }

        setTimeout(() => {
            const notifications = document.querySelector('.notification-container');
            if (notifications) {
                notifications.style.transition = "0.5s ease";
                notifications.style.opacity = "0";
                notifications.style.transform = "translate(-50%, -20px)";

                setTimeout(() => {
                    notifications.remove();
                }, 500);
            }
        }, 4000);
    </script>

</body>

</html>
