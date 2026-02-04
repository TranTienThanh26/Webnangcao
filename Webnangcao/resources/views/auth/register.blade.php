<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký - TTDFood</title>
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

        /* Lớp phủ mờ */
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

        .register-card {
            background: rgba(255, 255, 255, 0.9);
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 420px;
            text-align: center;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .register-card h2 {
            margin-bottom: 25px;
            color: #333;
            font-size: 30px;
            font-weight: 700;
        }

        .form-group {
            margin-bottom: 15px;
            text-align: left;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 10px;
            outline: none;
            font-size: 15px;
            transition: 0.3s;
        }

        .form-group input:focus {
            border-color: #FFCA40;
            box-shadow: 0 0 0 3px rgba(255, 202, 64, 0.2);
        }

        .btn-register {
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

        .btn-register:hover {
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
            text-align: left;
        }
    </style>
</head>
<body>

    <div class="bg-container"></div>

    <div class="overlay">
        <a href="/" class="logo-top">TTDFood</a>

        <div class="register-card">
            <h2>Tạo tài khoản</h2>

            @if ($errors->any())
                <div class="error-msg">
                    <ul style="margin-left: 15px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="/register">
                @csrf

                <div class="form-group">
                    <input type="text" name="name" placeholder="Họ và tên" required value="{{ old('name') }}">
                </div>

                <div class="form-group">
                    <input type="email" name="email" placeholder="Email (dùng để đăng nhập)" required value="{{ old('email') }}">
                </div>

                <div class="form-group">
                    <input type="password" name="password" placeholder="Mật khẩu (ít nhất 6 ký tự)" required>
                </div>

                <button type="submit" class="btn-register">Đăng ký ngay</button>
            </form>

            <p style="margin-top: 25px; color: #555;">
                Đã có tài khoản? <a href="/login" style="color: #333; font-weight: 700; text-decoration: none;">Đăng nhập</a>
            </p>
        </div>
    </div>

</body>
</html>
