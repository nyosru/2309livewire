<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Вход в&nbsp;админку — боба</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: system-ui, -apple-system, sans-serif;
            background: #f5f5f5;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
        .login-card {
            background: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 380px;
        }
        .login-card h1 {
            font-size: 22px;
            margin: 0 0 8px;
        }
        .login-card p {
            color: #666;
            font-size: 14px;
            margin: 0 0 24px;
        }
        .login-card label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 6px;
        }
        .login-card input[type="password"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            margin-bottom: 16px;
        }
        .login-card button {
            width: 100%;
            padding: 12px;
            background: #007bff;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
        }
        .login-card button:hover {
            background: #0056b3;
        }
        .login-error {
            color: #dc3545;
            font-size: 13px;
            margin-bottom: 12px;
        }
    </style>
</head>
<body>
<div class="login-card">
    <h1>Вход в&nbsp;админку</h1>
    <p>Управление рекламным блоком сайта боба</p>
    <form action="{{ route('boba.admin.login.submit') }}" method="post">
        @csrf
        <label for="password">Пароль</label>
        <input id="password" type="password" name="password" autocomplete="current-password" required autofocus>
        @error('password')<span class="login-error">{{ $message }}</span>@enderror
        <button type="submit">Войти</button>
    </form>
</div>
</body>
</html>
