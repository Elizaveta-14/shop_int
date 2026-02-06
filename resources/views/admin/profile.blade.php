<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Мой профиль — SHOP_INT</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
    <div class="flex h-screen">
        <div class="w-64 bg-slate-900 text-white p-6">
            <h2 class="text-2xl font-bold mb-8 text-indigo-400">SHOP_INT</h2>
            <nav class="space-y-4">
                <a href="/admin" class="block py-2 px-4 hover:bg-slate-800 rounded">Главная</a>
                <a href="/admin/profile" class="block py-2 px-4 bg-indigo-600 rounded font-bold">Профиль</a>
                <a href="/admin/orders" class="block py-2 px-4 hover:bg-slate-800 rounded">Заказы</a>
                <form action="/logout" method="POST" class="pt-4">
                    @csrf
                    <button class="text-red-400 text-sm hover:underline ml-4">Выйти из системы</button>
                </form>
            </nav>
        </div>

        <div class="flex-1 p-10 overflow-y-auto">
            <div class="max-w-2xl">
                <h1 class="text-3xl font-bold mb-2 text-slate-800">Настройки профиля</h1>
                <p class="text-gray-500 mb-8">Здесь вы можете изменить свое имя и обновить пароль доступа.</p>

                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="/admin/profile" method="POST" class="bg-white p-8 rounded-xl shadow-md space-y-6">
                    @csrf
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Ваша роль:</label>
                        <span class="px-3 py-1 bg-slate-100 text-slate-600 rounded-lg text-sm uppercase font-black">
                            {{ auth()->user()->role }}
                        </span>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Имя пользователя</label>
                        <input type="text" name="name" value="{{ $user->name }}" 
                               class="w-full border-gray-300 border p-3 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>

                    <div class="border-t pt-6">
                        <h3 class="font-bold text-slate-800 mb-4 text-lg">Смена пароля</h3>
                        <p class="text-xs text-gray-400 mb-4 italic">Оставьте поля пустыми, если не хотите менять пароль</p>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Новый пароль</label>
                                <input type="password" name="password" 
                                       class="w-full border-gray-300 border p-3 rounded-lg">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Подтверждение</label>
                                <input type="password" name="password_confirmation" 
                                       class="w-full border-gray-300 border p-3 rounded-lg">
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-3 rounded-lg hover:bg-indigo-700 transition shadow-lg">
                        Сохранить изменения
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
