<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập - TTDFood</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body, html {
            height: 100%;
            width: 100%;
            overflow: hidden;
        }

        /* Lớp nền cố định */
        .bg-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url("{{ asset('foods/background.jpg') }}") no-repeat center center;
            background-size: cover;
            z-index: -1;
        }

        /* Lớp phủ mờ để làm nổi bật form */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.9);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
            text-align: center;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .login-card h2 {
            margin-bottom: 30px;
            color: #333;
            font-size: 32px;
            font-weight: 700;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .form-group input {
            width: 100%;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 10px;
            outline: none;
            font-size: 16px;
            transition: 0.3s;
        }

        .form-group input:focus {
            border-color: #FFCA40;
            box-shadow: 0 0 0 3px rgba(255, 202, 64, 0.2);
        }

        .btn-login {
            background: #FFCA40;
            color: #000;
            border: none;
            padding: 14px;
            width: 100%;
            border-radius: 10px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-login:hover {
            background: #e5b639;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 202, 64, 0.4);
        }

        .logo-top {
            position: absolute;
            top: 30px;
            left: 30px;
            color: #fff;
            font-size: 28px;
            font-weight: 800;
            text-decoration: none;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }

        .error-msg {
            background: #fee2e2;
            color: #dc2626;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }
    </style>
</head>
<body>

    <!-- Hình nền -->
    <div class="bg-container"></div>

    <!-- Lớp phủ và Form -->
    <div class="overlay">
        <a href="/" class="logo-top">TTDFood</a>

        <div class="login-card">
            <h2>Đăng nhập</h2>

            @if ($errors->any())
                <div class="error-msg">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="/login">
                @csrf

                <div class="form-group">
                    <input type="email" name="email" placeholder="Email của bạn" required value="{{ old('email') }}">
                </div>

                <div class="form-group">
                    <input type="password" name="password" placeholder="Mật khẩu" required>
                </div>

                <button type="submit" class="btn-login">Đăng nhập</button>
            </form>

            <p style="margin-top: 25px; color: #555;">
                Chưa có tài khoản? <a href="/register" style="color: #333; font-weight: 700; text-decoration: none;">Đăng ký ngay</a>
            </p>
        </div>
    </div>

</body>
</html>
