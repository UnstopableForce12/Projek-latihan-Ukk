<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="{{ route('guest.login') }}" method="POST">
        @csrf
        <input type="text" placeholder="NISN" name="nisn">
        <input type="password" placeholder="password">
        <button>Login</button>
    </form>
</body>
</html>