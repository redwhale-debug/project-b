<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>會員登入</title>
</head>
<body>
    <h1>登入</h1>
    @foreach ($errors->all() as $error)
        <div style="color: red;">{{ $error }}</div>
    @endforeach

    <form action="/login" method="POST">
        @csrf
        <div>
            <label for="email">帳號: </label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        </div>
        <div>
            <label for="password">密碼: </label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit">登入</button>
    </form>
    <a href="/register">註冊新帳號</a>
</body>
</html>