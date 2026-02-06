<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Витрина SHOP_INT</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <header class="bg-white shadow p-4 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <a href="/" class="text-2xl font-bold text-indigo-600 italic underline">SHOP_INT</a>
            <a href="{{ route('cart.show') }}" class="bg-indigo-600 text-white px-6 py-2 rounded-xl font-bold hover:bg-indigo-700 transition">
                🛒 Корзина ({{ count((array) session('cart')) }})
            </a>
        </div>
    </header>

    <main class="max-w-7xl mx-auto p-10">
        @if(session('success'))
            <div class="bg-green-500 text-white p-4 rounded-xl mb-6 shadow-lg animate-bounce text-center">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($products as $product)
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl transition">
                <h3 class="font-bold text-xl text-gray-800 border-b pb-2 mb-4">{{ $product->name }}</h3>
                <p class="text-3xl font-black text-indigo-600 mb-6">{{ number_format($product->price, 0, ',', ' ') }} ₽</p>
                
                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full bg-gray-900 text-white py-3 rounded-xl font-bold hover:bg-indigo-600 transition">
                        Добавить в корзину
                    </button>
                </form>
            </div>
            @endforeach
        </div>
    </main>
</body>
</html>
