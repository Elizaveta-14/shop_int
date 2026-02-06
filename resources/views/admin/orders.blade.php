<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Управление заказами</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
    <div class="flex h-screen">
        <div class="w-64 bg-slate-900 text-white p-6">
            <h2 class="text-2xl font-bold mb-8 text-indigo-400">SHOP_INT</h2>
            <nav class="space-y-4">
                <a href="/admin" class="block py-2 px-4 hover:bg-slate-800 rounded">Главная</a>
                <a href="/admin/orders" class="block py-2 px-4 bg-indigo-600 rounded">Заказы</a>
                <a href="/admin/products" class="block py-2 px-4 hover:bg-slate-800 rounded">Товары</a>
                @if(auth()->user()->role == 'owner')
                <a href="/admin/users" class="block py-2 px-4 hover:bg-slate-800 rounded">Пользователи</a>
                @endif
            </nav>
        </div>

        <div class="flex-1 p-10 overflow-y-auto">
            <h1 class="text-3xl font-bold mb-6 text-slate-800">Список заказов</h1>
            
            <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 border-b text-slate-600 uppercase text-xs">
                        <tr>
                            <th class="p-4">№</th>
                            <th class="p-4">Клиент</th>
                            <th class="p-4">Товар</th>
                            <th class="p-4">Статус</th>
                            <th class="p-4">Действие</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($orders as $order)
                        <tr>
                            <td class="p-4">#{{ $order->id }}</td>
                            <td class="p-4">
                                <div class="font-bold">{{$order->customer_name}}</div>
                                <div class="text-xs text-indigo-600">{{$order->phone}}</div>
                            </td>
                            <td class="p-4 text-sm text-gray-600">{{$order->product_name}}</td>
                            <td class="p-4">
                                <span class="px-2 py-1 rounded-md text-[10px] font-black uppercase
                                    {{ $order->status == 'новый' ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700' }}">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="p-4">
                                <form action="/admin/orders/{{ $order->id }}/status" method="POST" class="flex gap-2">
                                    @csrf
                                    <select name="status" class="text-xs border rounded p-1">
                                        <option value="новый">Новый</option>
                                        <option value="оплачен">Оплачен</option>
                                        <option value="доставлен">Доставлен</option>
                                    </select>
                                    <button class="bg-slate-800 text-white text-[10px] px-2 py-1 rounded hover:bg-indigo-600">ОК</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
