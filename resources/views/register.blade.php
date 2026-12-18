<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>會員註冊</title>
</head>
<body>
    <h1>會員註冊</h1>
    @foreach ($errors->all() as $error)
        <div style="color: red;">{{ $error }}</div>
    @endforeach

    <form action="/register" method="POST">
        @csrf
        <div>
            <label for="name">姓名: </label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
        </div>
        <div>
            <label for="email">帳號: </label>
            <input type="email" id="email" name="email" required>
        </div>
        <div>
            <label for="password">密碼: </label>
            <input type="password" id="password" name="password" required>
        </div>
        <div>
            <label for="password_confirmation">確認密碼: </label>
            <input type="password" id="password_confirmation" name="password_confirmation" required>
        </div>
        <button type="submit">註冊</button>
    </form>
    <a href="/login">返回登入</a>
</body>
</html>