<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Inventaris</title>

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0f0f0f, #1a1a1a);
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #f1f1f1;
        }

        .login-container {
            background: #111;
            padding: 35px 40px;
            border-radius: 14px;
            width: 360px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.8);
            text-align: center;
        }

        h1 {
            margin-bottom: 25px;
            font-size: 1.6rem;
            color: #ffffff;
            letter-spacing: 0.5px;
        }

        input {
            width: 100%;
            padding: 12px 14px;
            margin: 12px 0;
            border-radius: 8px;
            border: 1px solid #333;
            background: #1b1b1b;
            color: #fff;
            font-size: 0.95rem;
            outline: none;
            transition: 0.3s;
        }

        input::placeholder {
            color: #888;
        }

        input:focus {
            border-color: #7c7cff;
            box-shadow: 0 0 0 2px rgba(124,124,255,0.25);
            background: #1f1f1f;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 15px;
            background: linear-gradient(135deg, #7c7cff, #5f5cff);
            color: white;
            font-size: 1rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
            font-weight: 600;
        }

        button:hover {
            background: linear-gradient(135deg, #5f5cff, #4a47d6);
            transform: translateY(-1px);
        }

        .message {
            margin-bottom: 15px;
            padding: 10px;
            border-radius: 6px;
            font-size: 0.9rem;
        }

        .error {
            background: rgba(255, 0, 0, 0.1);
            color: #ff6b6b;
            border: 1px solid rgba(255, 0, 0, 0.3);
        }

        .success {
            background: rgba(0, 123, 255, 0.1);
            color: #6fa8ff;
            border: 1px solid rgba(0, 123, 255, 0.3);
        }
    </style>
</head>
<body>

<div class="login-container">
    @if(session('gagal'))
        <div class="message error">{{ session('gagal') }}</div>
    @endif

    @if(session('berhasil'))
        <div class="message success">{{ session('berhasil') }}</div>
    @endif

    <h1>Login Inventaris</h1>

    <form action="/login/submit" method="post">
        @csrf
        <input type="email" name="email" placeholder="Masukkan email" required>
        <input type="password" name="password" placeholder="Masukkan password" required>
        <button type="submit">Masuk Aplikasi</button>
    </form>
</div>

</body>
</html>
