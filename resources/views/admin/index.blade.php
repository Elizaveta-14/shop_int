<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админка SHOP_INT</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
    <div class="flex h-screen">
        <div class="w-64 bg-slate-900 text-white p-6">
            <h2 class="text-2xl font-bold mb-8">SHOP_INT</h2>
            <nav class="space-y-4">
                <a href="/admin" class="block py-2 px-4 bg-slate-800 rounded">Главная</a>
                <a href="/admin/orders" class="block py-2 px-4 hover:bg-slate-700 rounded">Заказы</a>
                <a href="/" class="block py-2 px-4 text-slate-400 hover:text-white underline">На сайт</a>
            </nav>
        </div>
        <div class="flex-1 p-10">
            <h1 class="text-3xl font-bold mb-6">Добро пожаловать в админку!</h1>
            <div class="bg-white p-6 rounded-lg shadow-md border-t-4 border-indigo-500">
                <p class="text-gray-600">Система готова к работе. Используйте меню слева для управления магазином.</p>
            </div>
        </div>
    </div>
</body>
</html>
