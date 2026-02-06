<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Управление складом — SHOP_INT</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
    <div class="flex h-screen">
        <div class="w-64 bg-slate-900 text-white p-6 shadow-xl">
            <h2 class="text-2xl font-bold mb-8 text-indigo-400 text-center tracking-widest">SHOP_INT</h2>
            <nav class="space-y-4">
                <a href="/admin" class="block py-2 px-4 hover:bg-slate-800 rounded">Главная</a>
                <a href="/admin/products" class="block py-2 px-4 bg-indigo-600 rounded font-bold shadow-lg">Товары</a>
                <a href="/admin/orders" class="block py-2 px-4 hover:bg-slate-800 rounded">Заказы</a>
                @if(auth()->user()->role == 'owner')
                <a href="/admin/users" class="block py-2 px-4 hover:bg-slate-800 rounded text-slate-400">Пользователи</a>
                @endif
                <div class="pt-10 border-t border-slate-700">
                     <form action="/logout" method="POST"> @csrf <button class="text-red-400 hover:text-white text-sm">Выход</button></form>
                </div>
            </nav>
        </div>

        <div class="flex-1 p-10 overflow-y-auto">
            <h1 class="text-3xl font-black text-slate-800 mb-8 uppercase tracking-tight">Складской учет</h1>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="col-span-1">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
                        <h2 class="text-xl font-bold mb-6 text-indigo-900 italic">+ Новый товар</h2>
                        <form action="/admin/products" method="POST" enctype="multipart/form-data" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Название</label>
                                <input type="text" name="name" required class="w-full border rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Цена (₽)</label>
                                <input type="number" name="price" required class="w-full border rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Описание</label>
                                <textarea name="description" rows="3" class="w-full border rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none"></textarea>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Фото товара</label>
                                <input type="file" name="image" class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                            </div>
                            <button class="w-full bg-indigo-600 text-white font-black py-3 rounded-xl hover:bg-indigo-700 transition-all shadow-indigo-200 shadow-lg">
                                СОХРАНИТЬ НА СКЛАД
                            </button>
                        </form>
                    </div>
                </div>

                <div class="col-span-2">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-slate-50 border-b">
                                <tr>
                                    <th class="p-4 font-bold text-slate-400 text-xs">ФОТО</th>
                                    <th class="p-4 font-bold text-slate-400 text-xs">ТОВАР</th>
                                    <th class="p-4 font-bold text-slate-400 text-xs">ЦЕНА</th>
                                    <th class="p-4 font-bold text-slate-400 text-xs">УПРАВЛЕНИЕ</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($products as $product)
                                <tr class="hover:bg-indigo-50/30 transition">
                                    <td class="p-4 text-center">
                                        @if($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}" class="w-12 h-12 object-cover rounded-lg shadow-sm">
                                        @else
                                            <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center text-[10px] text-gray-400">НЕТ</div>
                                        @endif
                                    </td>
                                    <td class="p-4">
                                        <div class="font-bold text-slate-700 uppercase text-sm tracking-tighter">{{$product->name}}</div>
                                        <div class="text-[10px] text-gray-400 italic italic tracking-widest">ID: #{{$product->id}}</div>
                                    </td>
                                    <td class="p-4 font-black text-indigo-600 tracking-tighter">{{$product->price}} ₽</td>
                                    <td class="p-4 text-center">
                                        <form action="/admin/products/{{ $product->id }}/delete" method="POST" onsubmit="return confirm('Удалить?')">
                                            @csrf
                                            <button class="text-red-400 hover:text-red-700 transition">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                                </svg>
                                            </button>
                                        </form>
                                    </td>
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
