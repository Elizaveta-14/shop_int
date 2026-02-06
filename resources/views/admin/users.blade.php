<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Управление персоналом</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
    <div class="flex h-screen">
        <div class="w-64 bg-slate-900 text-white p-6">
            <h2 class="text-2xl font-bold mb-8 text-indigo-400">SHOP_INT</h2>
            <nav class="space-y-4">
                <a href="/admin" class="block py-2 px-4 hover:bg-slate-800 rounded text-slate-300">Главная</a>
                <a href="/admin/users" class="block py-2 px-4 bg-indigo-600 rounded font-bold">Пользователи</a>
                <a href="/admin/orders" class="block py-2 px-4 hover:bg-slate-800 rounded text-slate-300">Заказы</a>
            </nav>
        </div>

        <div class="flex-1 p-10 overflow-y-auto">
            <h1 class="text-3xl font-bold text-slate-800 mb-8">Управление сотрудниками</h1>

            <div class="grid grid-cols-3 gap-8">
                <div class="col-span-1">
                    <div class="bg-white p-6 rounded-xl shadow-md border-t-4 border-indigo-500">
                        <h2 class="text-xl font-bold mb-4">Новый сотрудник</h2>
                        
                        @if($errors->any())
                            <div class="bg-red-50 text-red-500 p-3 rounded mb-4 text-sm">
                                <ul>
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if(session('success'))
                            <div class="bg-green-50 text-green-600 p-3 rounded mb-4 text-sm font-bold">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form action="/admin/users" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-sm font-medium mb-1">Имя</label>
                                <input type="text" name="name" value="{{ old('name') }}" required class="w-full border rounded p-2 outline-none focus:ring-2 focus:ring-indigo-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Email</label>
                                <input type="email" name="email" value="{{ old('email') }}" required class="w-full border rounded p-2 outline-none focus:ring-2 focus:ring-indigo-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Роль</label>
                                <select name="role" class="w-full border rounded p-2">
                                    <option value="owner">Владелец</option>
                                    <option value="warehouse_manager">Менеджер склада</option>
                                    <option value="order_manager">Менеджер заказов</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Пароль</label>
                                <input type="password" name="password" required class="w-full border rounded p-2 outline-none focus:ring-2 focus:ring-indigo-500">
                            </div>
                            <button class="w-full bg-indigo-600 text-white font-bold py-2 rounded-lg hover:bg-indigo-700 transition">
                                Создать аккаунт
                            </button>
                        </form>
                    </div>
                </div>

                <div class="col-span-2">
                    <div class="bg-white rounded-xl shadow-md overflow-hidden">
                        <table class="w-full text-left">
                            <thead class="bg-slate-50 border-b">
                                <tr>
                                    <th class="p-4 text-xs uppercase text-slate-400">Сотрудник</th>
                                    <th class="p-4 text-xs uppercase text-slate-400">Роль</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($users as $user)
                                <tr class="hover:bg-slate-50">
                                    <td class="p-4">
                                        <div class="font-bold">{{$user->name}}</div>
                                        <div class="text-xs text-slate-400">{{$user->email}}</div>
                                    </td>
                                    <td class="p-4 font-mono text-xs">{{$user->role}}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
