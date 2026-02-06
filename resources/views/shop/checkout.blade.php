<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Оформление заказа — SHOP_INT</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-indigo-600 flex items-center justify-center min-h-screen p-6">
    <div class="max-w-md w-full bg-white p-10 rounded-3xl shadow-2xl">
        <h1 class="text-2xl font-black text-gray-800 mb-2">Завершение заказа</h1>
        <p class="text-gray-500 mb-8">Оставьте ваши данные, чтобы мы могли связаться с вами.</p>
        
        <form action="{{ route('checkout.store') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Ваше имя</label>
                <input type="text" name="customer_name" required placeholder="Иван Иванов" 
                       class="w-full border-2 border-gray-100 rounded-xl p-4 focus:border-indigo-500 outline-none transition">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Контактный телефон</label>
                <input type="text" name="phone" required placeholder="+7 (999) 000-00-00" 
                       class="w-full border-2 border-gray-100 rounded-xl p-4 focus:border-indigo-500 outline-none transition">
            </div>
            <button type="submit" class="w-full bg-indigo-600 text-white py-4 rounded-2xl font-black text-lg hover:bg-indigo-700 transition transform hover:scale-105">
                ПОДТВЕРДИТЬ И ЗАКАЗАТЬ
            </button>
        </form>
        
        <a href="{{ route('cart.show') }}" class="block text-center mt-6 text-gray-400 hover:text-gray-600 transition">Вернуться в корзину</a>
    </div>
</body>
</html>
