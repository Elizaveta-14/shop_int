<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход в админку</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <form action="{{ route('login') }}" method="POST" class="bg-white p-8 rounded-xl shadow-md w-96">
        @csrf
        <h1 class="text-2xl font-bold mb-6">Авторизация</h1>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" class="w-full border rounded p-2" required>
        </div>
        <div class="mb-6">
            <label class="block text-sm font-medium mb-1">Пароль</label>
            <input type="password" name="password" class="w-full border rounded p-2" required>
        </div>
        <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded font-bold">Войти</button>
    </form>
</body>
</html>
