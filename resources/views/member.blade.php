<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>會員中心</title>
</head>
<body>
    <h1>會員中心</h1>
    <p>歡迎你, {{ $user->name }}</p>

    <p>會員編號: {{ $user->id }}</p>
    
    <p>電子郵件: {{ $user->email }}</p>

    <form method="POST" action="/logout">
        @csrf
        <button type="submit">登出</button>
    </form>
</body>
</html>